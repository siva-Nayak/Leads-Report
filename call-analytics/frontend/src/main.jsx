import React, { useMemo, useState } from 'react';
import { createRoot } from 'react-dom/client';
import 'bootstrap/dist/css/bootstrap.min.css';
import { Bar, Doughnut, Line } from 'react-chartjs-2';
import { Chart as ChartJS, ArcElement, BarElement, CategoryScale, Legend, LineElement, LinearScale, PointElement, Tooltip } from 'chart.js';
import './styles.css';
ChartJS.register(ArcElement, BarElement, CategoryScale, Legend, LineElement, LinearScale, PointElement, Tooltip);

const calls = [
  ['Maya Rao', 'Outgoing', '12m 22s', 'Demo booked', '09:42'], ['Rohan Gupta', 'Incoming', '6m 26s', 'Connected', '08:10'], ['Ananya Iyer', 'Missed', '—', 'Call back', '07:25'], ['Sameer Khan', 'Outgoing', '8m 41s', 'Connected', 'Yesterday']
];
const nav = ['Overview', 'Call logs', 'Customers', 'Employees', 'Leads', 'Reports', 'Analytics', 'Notifications', 'Settings'];
function App() {
  const [active, setActive] = useState('Overview'); const [dark, setDark] = useState(false); const [search, setSearch] = useState('');
  const filtered = useMemo(() => calls.filter(c => c.join(' ').toLowerCase().includes(search.toLowerCase())), [search]);
  const trend = { labels:['Mon','Tue','Wed','Thu','Fri','Sat','Sun'], datasets:[{label:'Calls',data:[18,24,20,31,28,16,12],borderColor:'#5b5ce2',backgroundColor:'rgba(91,92,226,.12)',fill:true,tension:.4,borderWidth:3}] };
  return <div className={dark ? 'app dark' : 'app'}>
    <aside className="sidebar"><div className="brand"><span className="brand-mark">K</span><span>Kinetiq</span></div><p className="workspace">CALL INTELLIGENCE</p>
      {nav.map(item => <button key={item} className={active===item?'nav-link active':'nav-link'} onClick={()=>setActive(item)}><span>{item==='Overview'?'⌂':item==='Call logs'?'☎':item==='Customers'?'◉':'◇'}</span>{item}</button>)}
      <div className="profile"><div className="avatar">KA</div><div><strong>Kinetiq Admin</strong><small>Administrator</small></div><span>⌄</span></div></aside>
    <main className="content"><header><div><p className="eyebrow">MONDAY, JULY 27</p><h1>{active === 'Overview' ? 'Good morning, Kinetiq Admin' : active}</h1><p className="subcopy">Here’s what’s happening across your calling teams today.</p></div><div className="header-actions"><button className="icon-btn" onClick={()=>setDark(!dark)}>{dark?'☀':'☾'}</button><button className="icon-btn">♧<i/></button><button className="new-call">+ Log a call</button></div></header>
      <section className="kpis">{[['Total calls','1,284','↑ 12.6%','violet'],['Connected','943','73.4% rate','blue'],['Missed calls','86','↓ 8.1%','orange'],['Avg. talk time','4m 38s','↑ 34 sec','green']].map(([label,value,delta,kind])=><article className="kpi" key={label}><div className={'kpi-icon '+kind}>⌁</div><div><span>{label}</span><h2>{value}</h2><small className={delta.includes('↓')?'down':''}>{delta}</small></div></article>)}</section>
      <section className="main-grid"><article className="panel chart-panel"><div className="panel-head"><div><h3>Call activity</h3><p>Volume and connections this week</p></div><select defaultValue="week"><option value="week">This week</option></select></div><Line data={trend} options={{plugins:{legend:{display:false}},scales:{y:{grid:{color:'rgba(120,130,160,.12)'},ticks:{stepSize:10}},x:{grid:{display:false}}}}}/></article>
      <article className="panel outcome"><div className="panel-head"><div><h3>Call outcomes</h3><p>Last 7 days</p></div><button className="plain">View report →</button></div><div className="donut"><Doughnut data={{labels:['Connected','Missed','Rejected'],datasets:[{data:[73,18,9],backgroundColor:['#5b5ce2','#f6ad55','#ee7181'],borderWidth:0,cutout:'72%'}]}} options={{plugins:{legend:{display:false}}}}/><strong>73<small>%</small><em>Connected</em></strong></div><div className="legend"><span><i className="l1"/>Connected <b>943</b></span><span><i className="l2"/>Missed <b>231</b></span><span><i className="l3"/>Rejected <b>110</b></span></div></article></section>
      <section className="lower-grid"><article className="panel calls"><div className="panel-head"><div><h3>Recent calls</h3><p>Latest activity across your teams</p></div><button className="plain">View all →</button></div><input aria-label="Search calls" placeholder="Search calls..." value={search} onChange={e=>setSearch(e.target.value)}/><table><thead><tr><th>CONTACT</th><th>TYPE</th><th>DURATION</th><th>OUTCOME</th><th>TIME</th></tr></thead><tbody>{filtered.map((c,i)=><tr key={i}><td><span className={'contact c'+i}>{c[0].split(' ').map(x=>x[0]).join('')}</span>{c[0]}</td><td><span className={'type '+c[1].toLowerCase()}>{c[1]}</span></td><td>{c[2]}</td><td>{c[3]}</td><td>{c[4]}</td></tr>)}</tbody></table></article>
      <article className="panel performers"><div className="panel-head"><div><h3>Top performers</h3><p>By connected calls</p></div><button className="plain">See all</button></div>{[['Aarav Mehta','44','89'],['Diya Sharma','38','84'],['Kabir Singh','31','79']].map((p,i)=><div className="performer" key={p[0]}><span className={'rank r'+i}>{i+1}</span><span className="contact">{p[0].split(' ').map(x=>x[0]).join('')}</span><div><strong>{p[0]}</strong><small>{p[1]} calls · {p[2]}% connected</small></div><b>{p[2]}%</b></div>)}</article></section>
    </main></div>
}
createRoot(document.getElementById('root')).render(<App/>);
