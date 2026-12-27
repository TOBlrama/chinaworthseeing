
(()=>{
const el=id=>document.getElementById('cws-'+id), y=el('yuan'), f=el('other'), c=el('currency'), r=el('rate'), n=el('notice');
const base={USD:1.0695,EUR:1,GBP:.83718,CAD:1.5362,AUD:1.6412,SGD:1.3894,JPY:173.21,HKD:8.3825,KRW:1427.52,CHF:.9249,NZD:1.9855,MYR:4.4481};
const custom={};
for(const code in base)c.add(new Option(code,code));
let source=y;
function update(){
const target=source===y?f:y,amount=source.valueAsNumber,rate=r.valueAsNumber;
const result=source===y?amount/rate:amount*rate;
target.value=amount>=0&&rate>0&&Number.isFinite(result)?result.toFixed(2):'';
n.textContent=!(rate>0)?'Enter a rate greater than zero.':amount<0?'Enter a non-negative amount.':(custom[c.value]?'Manual rate for this session.':'ECB reference rates · 24 Dec 2026.')+' Offline estimate only. Fees excluded.';
}
function load(){el('unit').textContent=c.value;r.value=custom[c.value]||(7.1433/base[c.value]).toFixed(8);update()}
for(const field of [y,f])field.oninput=()=>{source=field;update()};
r.oninput=()=>{if(r.valueAsNumber>0)custom[c.value]=r.value;update()};
c.onchange=()=>{if(y.value!=='')source=y;load()};
el('reset').onclick=()=>{delete custom[c.value];load()};load();
})();
