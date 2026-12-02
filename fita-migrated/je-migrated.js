(function(){
  const replacements=[
    [/Focus[’']d IT Academy/gi,'Disha Computer Classes'],
    [/FITA Academy/gi,'Disha Computer Classes'],
    [/FITA/gi,'Disha Computer Classes'],
    [/93450\s*45466/g,'+91 70146 92039'],
    [/9345045466/g,'7014692039'],
    [/FITA’s/gi,"Disha Computer Classes'"],
    [/FITA's/gi,"Disha Computer Classes's"]
  ];
  function rewrite(node){
    if(node.nodeType===Node.TEXT_NODE){let s=node.nodeValue;for(const [re,to] of replacements)s=s.replace(re,to);if(s!==node.nodeValue)node.nodeValue=s;return}
    if(node.nodeType!==Node.ELEMENT_NODE||['SCRIPT','STYLE','SVG'].includes(node.tagName))return;
    for(const attr of ['title','alt','aria-label'])if(node.hasAttribute(attr)){let s=node.getAttribute(attr);for(const [re,to] of replacements)s=s.replace(re,to);node.setAttribute(attr,s)}
    node.childNodes.forEach(rewrite)
  }
  document.addEventListener('DOMContentLoaded',()=>{rewrite(document.body);document.title=document.title.replace(/FITA/gi,'Disha Computer Classes');});
})();
