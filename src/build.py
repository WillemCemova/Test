import base64,re
svg=open('assets/logo.svg').read()
logo=svg.replace('width="1031.96" height="193" ','').replace(' overflow="hidden"','').replace('xmlns:xlink="http://www.w3.org/1999/xlink" ','').replace('<svg ','<svg role="img" aria-label="Cemova" ',1)
p=re.findall(r'<path d="[^"]*" fill="#F4F2ED"/>|<circle[^>]*/>',logo)
mark='<svg viewBox="0 0 200 193" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">'+p[0]+p[1]+'</svg>'
u=lambda f:'data:image/jpeg;base64,'+base64.b64encode(open('assets/'+f,'rb').read()).decode()
h=open('index.src.html').read()
parts={'{{STYLE}}':open('style.part.css').read(),'{{PROBLEM}}':open('problem.part.html').read(),'{{PILOT}}':open('pilot.part.html').read(),'{{FAQ}}':open('faq_cta_footer.part.html').read()}
for k,v in parts.items(): h=h.replace(k,v)
for k,v in {'{{LOGO}}':logo,'{{MARK}}':mark,'{{POSTER}}':u('poster.jpg'),'{{WILLEM}}':u('willem.jpg'),'{{LUKAS}}':u('lukas.jpg'),'{{DAVID}}':u('david.jpg')}.items(): h=h.replace(k,v)
assert '{{' not in h, re.findall(r'\{\{\w+\}\}',h)
open('../index.html','w').write(h); print(len(h))
