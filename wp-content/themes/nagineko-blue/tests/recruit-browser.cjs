// Review only. NODE_PATH points to the temporary Playwright installation.
const { chromium } = require('playwright');
const { execFileSync } = require('node:child_process');
const assert = require('node:assert/strict');
const base = 'http://127.0.0.1:18080';
function fixture(action) { return execFileSync('docker', ['exec','nagineko-review-wordpress-1','php','/var/www/html/wp-content/themes/nagineko-blue/tests/recruit-integration.php',action],{encoding:'utf8'}).trim(); }
async function post(page, values) {
 const form = new URLSearchParams(); for (const [k,v] of Object.entries(values)) form.append(k,v);
 return page.request.post(base+'/wp-admin/admin-post.php',{data:form.toString(),headers:{'content-type':'application/x-www-form-urlencoded'},maxRedirects:0});
}
function status(response, expected) { assert.equal(response.status(),303); assert.ok(response.headers().location.includes('application='+expected),response.headers().location); }
(async()=>{
 const browser=await chromium.launch({executablePath:process.env.CHROMIUM_PATH || '/home/ubuntu/.cache/ms-playwright/chromium-1243/chrome-linux64/chrome',headless:true,args:['--no-sandbox']});
 const page=await browser.newPage(); const errors=[]; page.on('pageerror',e=>errors.push(e.message));
 try {
 fixture('draft');
 assert.equal((await page.goto(base+'/recruit/')).status(),404);
 await page.goto(base+'/'); assert.equal(await page.locator('a[href$="/recruit/"]').count(),0);
 assert.equal((await post(page,{action:'nagineko_recruit'})).status(),403);
 const admin=await browser.newContext();
 await admin.addCookies(JSON.parse(fixture('cookie')).map(c=>({...c,url:base})));
 const preview=await admin.newPage();
 const info=JSON.parse(fixture('stats'));
 await preview.goto(base+'/?page_id='+info.page_id+'&preview=true');
 assert.equal(await preview.locator('.recruit-page h1').count(),1);
 assert.equal(await preview.locator('button[type=submit]').isDisabled(),true);
 await preview.screenshot({path:'/tmp/nagineko-recruit-review/recruit-draft.png',fullPage:true});
 await preview.goto(base+'/wp-admin/post.php?post='+info.page_id+'&action=edit');
 assert.equal(await preview.locator('[name="recruit_conditions[location]"]').count(),1);
 assert.equal(await preview.locator('[name="recruit_conditions[verified]"]').isChecked(),false);
 await admin.close();
 fixture('open');
 for(const width of [390,768,1024,1440]) {
  await page.setViewportSize({width,height:900});
  for(const route of ['/','/community/','/recruit/']) {
   assert.equal((await page.goto(base+route)).status(),200);
   await page.evaluate(()=>document.fonts.ready);
   assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth>innerWidth),false,route+' width '+width);
   assert.equal(await page.locator('header a[href$="/recruit/"]').count(),1);
   assert.equal(await page.locator('footer a[href$="/community/"]').count(),1);
   if(width<=1250) { await page.locator('.menu-button').click(); assert.equal(await page.locator('.nav').isVisible(),true); await page.locator('.nav a').first().focus(); await page.keyboard.press('Escape'); assert.equal(await page.locator('.menu-button').getAttribute('aria-expanded'),'false'); }
   if([390,1440].includes(width) && route!=='/')await page.screenshot({path:'/tmp/nagineko-recruit-review/'+route.replaceAll('/','')+'-'+width+'.png',fullPage:true});
   if(route==='/recruit/') { assert.match(await page.title(),/Webシステムエンジニア/); assert.match(await page.locator('meta[name=description]').getAttribute('content'),/採用/); assert.equal(await page.locator('meta[property="og:url"]').getAttribute('content'),base+'/recruit/'); }
  }
 }
 fixture('clear');
 await page.goto(base+'/recruit/');
 const nonce=await page.locator('[name=recruit_nonce]').inputValue();
 const valid={action:'nagineko_recruit',recruit_nonce:nonce,name:'Review Unique Applicant',email:'applicant@example.invalid',years:'0.5',agree:'1',pr:"quote ' <script>alert(1)</script>",'technologies[]':'Python'};
 for(const [extra,result] of [[{recruit_nonce:''},'error'],[{years:'-1'},'invalid'],[{agree:''},'invalid'],[{website:'spam'},'invalid'],[{github:'https://example.com'},'invalid'],[{years:'81'},'invalid'],[{'technologies[0][]':'Python'},'invalid']]) status(await post(page,{...valid,...extra}),result);
 status(await post(page,valid),'sent');
 let saved=JSON.parse(fixture('stats'));
 assert.equal(saved.entries.length,1); assert.equal(saved.entries[0].type,'recruit_entry');
 assert.ok(!saved.entries[0].content.includes('<script>')); assert.match(saved.entries[0].content,/希望しない/);
 assert.equal(saved.mail.to,'recruit@example.invalid'); assert.ok(!saved.mail.message.includes('applicant@example.invalid'));
 status(await post(page,valid),'limited');
 assert.equal((await page.request.get(base+'/wp-json/wp/v2/recruit_entry')).status(),404);
 assert.equal((await page.goto(base+'/?post_type=recruit_entry&p='+saved.entries[0].id)).status(),404);
 await page.goto(base+'/?s=Review+Unique+Applicant'); assert.equal(await page.locator('main').innerText().then(s=>s.includes('applicant@example.invalid')),false);
 await page.goto(base+'/recruit/?application=sent'); assert.equal(await page.getByRole('status').count(),1);
 fixture('clear'); fixture('save-fail');
 status(await post(page,valid),'error'); assert.equal(JSON.parse(fixture('stats')).entries.length,0);
 fixture('save-ok'); fixture('mail-fail');
 status(await post(page,{...valid,community_optin:'1'}),'sent');
 assert.match(JSON.parse(fixture('stats')).entries[0].content,/希望する/);
 fixture('clear');
 const simultaneous=await Promise.all(Array.from({length:8},()=>post(page,valid)));
 assert.equal(simultaneous.filter(r=>r.headers().location.includes('application=sent')).length,1);
 assert.equal(simultaneous.filter(r=>r.headers().location.includes('application=limited')).length,7);
 fixture('clear');
 for(let n=0;n<30;n++) status(await post(page,{action:'nagineko_recruit'}),'error');
 status(await post(page,{action:'nagineko_recruit'}),'limited');
 fixture('clear');
 await page.goto(base+'/community/');
 const community={action:'nagineko_community',community_nonce:await page.locator('[name=community_nonce]').inputValue(),nickname:'Review Learner',email:'learner@example.invalid',score:'250',interest:'両方',agree:'1'};
 for(const extra of [{score:'249'},{agree:''},{interest:'other'},{'introduction[]':'malformed'}]) status(await post(page,{...community,...extra}),'invalid');
 status(await post(page,community),'sent'); status(await post(page,community),'limited');
 assert.equal(JSON.parse(fixture('stats')).entries[0].type,'community_entry');
 assert.ok(!(await page.content()).includes('line.me/'));
 fixture('clear');
 await page.goto(base+'/');
 const contact={action:'nagineko_contact',nagineko_nonce:await page.locator('[name=nagineko_nonce]').inputValue(),name:'Review Contact',email:'contact@example.invalid',message:'Review only'};
 const response=await post(page,contact); assert.ok(response.headers().location.includes('contact=sent'));
 assert.match(JSON.parse(fixture('stats')).mail.subject,/サイトお問い合わせ/);
 assert.equal((await page.goto(base+'/portfolio/')).status(),200);
 assert.deepEqual(errors,[]);
 console.log('PASS: draft privacy/admin editor/disabled form, 3 pages × 4 widths, navigation/keyboard/SEO, recruit and community POST validation/save/success/duplicate, DB failure retry/mail failure, concurrent rate limit/IP quota, private REST/URLs, existing contact and portfolio.');
 } finally { fixture('draft'); await browser.close(); }
})().catch(e=>{console.error(e);process.exit(1)});
