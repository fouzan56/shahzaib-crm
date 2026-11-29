document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".demo-grid button").forEach(btn => btn.addEventListener("click", () => {
    document.querySelector('[name="username"]').value = btn.dataset.user;
    document.querySelector('[name="password"]').value = btn.dataset.pass;
    document.querySelector('[name="username"]').focus();
  }));

  const titles = {
    overview:["Overview","Here's what's happening at your workshop today."],
    appointments:["Appointments","Schedule and track customer bookings."],
    customers:["Customers","Keep customer contact details and service history organized."],
    vehicles:["Vehicles","View registered vehicles and their service records."],
    jobs:["Service jobs","Track repair work from check-in to completion."],
    invoices:["Invoices","Review payments and outstanding balances."],
    team:["Staff & team","Your workshop team and assigned responsibilities."],
    reports:["Reports","A snapshot of workshop performance."]
  };
  const sample = {
    appointments:[["AC-1024","Mohammad Ali","Toyota Corolla · LEA-4821","Oil change","09:00 AM","Completed"],["AC-1025","Sana Khalid","Honda Civic · ABC-2024","Full service","10:30 AM","In progress"],["AC-1026","Omar Raza","Suzuki Swift · ICT-7712","Brake inspection","11:45 AM","Waiting"]],
    customers:[["CUS-001","Mohammad Ali","0300-1234567","m.ali@email.com","3 vehicles"],["CUS-002","Sana Khalid","0301-7654321","sana@email.com","1 vehicle"],["CUS-003","Omar Raza","0321-5550190","omar@email.com","2 vehicles"]],
    vehicles:[["VEH-001","Toyota Corolla","LEA-4821","Mohammad Ali","2021"],["VEH-002","Honda Civic","ABC-2024","Sana Khalid","2023"],["VEH-003","Suzuki Swift","ICT-7712","Omar Raza","2020"]],
    jobs:[["JOB-301","Honda Civic · ABC-2024","Engine oil & filter","Bilal Hussain","In progress"],["JOB-302","Kia Sportage · LEA-1190","Engine diagnostics","Bilal Hussain","Waiting"],["JOB-303","Toyota Corolla · LEA-4821","Oil change","Usman Malik","Completed"]],
    invoices:[["INV-2084","Mohammad Ali","₨ 18,500","Paid","Nov 29, 2026"],["INV-2085","Sana Khalid","₨ 42,000","Pending","Nov 29, 2026"],["INV-2086","Omar Raza","₨ 9,800","Overdue","Nov 27, 2026"]],
    team:[["AK","Ayesha Khan","Administrator","Full access"],["UM","Usman Malik","Service Manager","Workshop operations"],["SA","Sara Ahmed","Service Advisor","Appointments & customers"],["BH","Bilal Hussain","Technician","Service jobs"],["HN","Hira Noor","Cashier","Invoices & payments"]],
    reports:[["Monthly revenue","₨ 845,000","↑ 8.4%"],["Completed jobs","186","↑ 12%"],["New customers","42","↑ 6.2%"]]
  };
  const headers = {appointments:["ID","CUSTOMER","VEHICLE","SERVICE","TIME","STATUS"],customers:["ID","CUSTOMER","PHONE","EMAIL","VEHICLES"],vehicles:["ID","VEHICLE","REGISTRATION","OWNER","YEAR"],jobs:["JOB ID","VEHICLE","SERVICE","ASSIGNED TO","STATUS"],invoices:["INVOICE","CUSTOMER","AMOUNT","STATUS","DATE"],team:["","STAFF MEMBER","ROLE","ACCESS"],reports:["METRIC","THIS MONTH","CHANGE"]};
  const viewTitle = document.getElementById("pageTitle");
  const pageSub = document.getElementById("pageSub");
  const genericTitle = document.getElementById("genericTitle");
  const genericDesc = document.getElementById("genericDesc");
  const genericContent = document.getElementById("genericContent");
  const overview = document.getElementById("overviewView");
  const generic = document.getElementById("genericView");
  const crumb = document.getElementById("crumb");
  function render(view) {
    document.querySelectorAll(".nav-item").forEach(a => a.classList.toggle("active", a.dataset.view === view));
    crumb.textContent = titles[view][0];
    viewTitle.textContent = titles[view][0];
    pageSub.textContent = titles[view][1];
    overview.classList.toggle("hidden", view !== "overview");
    generic.classList.toggle("hidden", view === "overview");
    if(view === "overview") return;
    genericTitle.textContent = titles[view][0];
    genericDesc.textContent = titles[view][1];
    const rows = sample[view] || [];
    genericContent.innerHTML = `<div class="table-wrap"><table><thead><tr>${headers[view].map(h=>`<th>${h}</th>`).join("")}</tr></thead><tbody>${rows.map(row=>`<tr>${row.map((v,i)=>`<td>${view==="team"&&i===0?`<span class="mini-avatar a${(rows.indexOf(row)%5)+1}">${v}</span>`:v}</td>`).join("")}</tr>`).join("")}</tbody></table></div>`;
    document.getElementById("genericAdd").style.display = ["team","reports"].includes(view) ? "none" : "inline-block";
  }
  document.querySelectorAll("[data-view]").forEach(a => a.addEventListener("click", e => { e.preventDefault(); render(a.dataset.view); document.getElementById("sidebar").classList.remove("open"); }));
  document.getElementById("newAppointment")?.addEventListener("click", () => openQuickForm("appointments"));
  document.getElementById("genericAdd")?.addEventListener("click", () => {
    const active = document.querySelector(".nav-item.active")?.dataset.view || "appointments";
    openQuickForm(active);
  });
  function openQuickForm(type) {
    const labels = {appointments:["Customer name","Vehicle / registration","Service required"],customers:["Customer name","Phone number","Email address"],vehicles:["Vehicle make & model","Registration number","Owner name"],jobs:["Vehicle / registration","Service required","Assigned technician"],invoices:["Customer name","Amount (PKR)","Payment status"]};
    const fields = labels[type] || labels.appointments;
    const values = fields.map((f,i)=>prompt(f + ":"));
    if(values.some(v=>v===null)) return;
    const payload = Object.fromEntries(fields.map((f,i)=>[f,values[i]]));
    fetch(`api.php?action=add&type=${type}`,{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(payload)})
      .then(r=>r.json()).then(data=>showToast(data.success?"Record saved to records.json":"Could not save record"))
      .catch(()=>showToast("Could not connect to PHP server"));
  }
  function showToast(msg){const t=document.getElementById("toast");t.textContent=msg;t.classList.add("show");setTimeout(()=>t.classList.remove("show"),2600);}
  document.getElementById("mobileMenu")?.addEventListener("click",()=>document.getElementById("sidebar").classList.toggle("open"));
});
