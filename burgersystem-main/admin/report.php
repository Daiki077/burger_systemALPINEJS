<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reports</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.16.2/dist/cdn.min.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/jspdf-autotable@3.8.3/dist/jspdf.plugin.autotable.min.js"></script>
  <style>
    body { background-color: aquamarine; font-family: Arial, sans-serif; }
    h3 { text-shadow: 1px 1px #fff; }
    .card { border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.2); }
  </style>
</head>
<body class="p-3" x-data="reportApp()">
<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="m-0">Transaction Reports (Alpine.js)</h3>
    <a href="logout.php" class="btn btn-outline-secondary btn-sm">Logout</a>
  </div>

  <div class="card mb-3">
    <div class="card-body">
      <form @submit.prevent="loadReport" class="row g-2 align-items-end">
        <div class="col-auto">
          <label class="form-label">Date start</label>
          <input type="date" class="form-control" x-model="date_start">
        </div>
        <div class="col-auto">
          <label class="form-label">Date end</label>
          <input type="date" class="form-control" x-model="date_end">
        </div>
        <div class="col-auto">
          <button class="btn btn-primary" type="submit">Filter</button>
        </div>
        <div class="col-auto ms-auto">
          <button type="button" class="btn btn-outline-dark" @click="exportPDF()">Print PDF</button>
        </div>
      </form>
    </div>
  </div>

  <div class="card">
    <div class="table-responsive">
      <table class="table table-striped table-hover m-0">
        <thead>
          <tr>
            <th>#</th>
            <th>Date</th>
            <th>Cashier</th>
            <th>Received By</th>
            <th>Received At</th>
            <th>Total (₱)</th>
            <th>Paid (₱)</th>
            <th>Change (₱)</th>
          </tr>
        </thead>
        <tbody>
          <template x-for="(o,i) in orders" :key="i">
            <tr>
              <td x-text="i+1"></td>
              <td x-text="o.date_added"></td>
              <td x-text="o.cashier || '-'"></td>
              <td x-text="o.received_by_name || '-'"></td>
              <td x-text="o.received_at || '-'"></td>
              <td x-text="Number(o.total).toFixed(2)"></td>
              <td x-text="o.payment_amount!==null ? Number(o.payment_amount).toFixed(2) : '-'"></td>
              <td x-text="o.change_amount!==null ? Number(o.change_amount).toFixed(2) : '-'"></td>
            </tr>
          </template>
        </tbody>
        <tfoot>
          <tr>
            <th colspan="3" class="text-end">Grand Total:</th>
            <th x-text="'₱'+total_sum"></th>
            <th></th>
            <th></th>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>

<script>
function reportApp(){
  return {
    date_start:'', date_end:'', orders:[], total_sum:0,
    async loadReport(){
      try{
        const fd = new FormData();
        fd.append('action','report');
        if(this.date_start) fd.append('date_start', this.date_start);
        if(this.date_end) fd.append('date_end', this.date_end);
        const res = await fetch('api/handler.php',{ method:'POST', body:fd }).then(r=>r.json());
        if(!res.success) throw res.message;
        this.orders = res.orders || [];
        this.total_sum = Number(res.total_sum||0).toFixed(2);
      } catch(e){
        Swal.fire('Error', e || 'Failed to load', 'error');
      }
    },
    async exportPDF(){
      try{
        const fd = new FormData();
        fd.append('action','report');
        if(this.date_start) fd.append('date_start', this.date_start);
        if(this.date_end) fd.append('date_end', this.date_end);
        const res = await fetch('api/handler.php',{ method:'POST', body:fd }).then(r=>r.json());
        if(!res.success) throw res.message;
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF({ unit:'pt', format:'a4' });
        doc.setFontSize(16); doc.text('Transaction Report',40,40);
        doc.setFontSize(10); doc.text(`From ${this.date_start || 'all'} to ${this.date_end || 'all'}`,40,58);
        const rows = (res.orders||[]).map((o,i)=>[
          i+1,o.date_added,o.cashier||'-',o.received_by_name||'-',o.received_at||'-',
          Number(o.total).toFixed(2),
          o.payment_amount!==null ? Number(o.payment_amount).toFixed(2) : '-',
          o.change_amount!==null ? Number(o.change_amount).toFixed(2) : '-'
        ]);
        doc.autoTable({
          startY:80,
          head:[["#","Date","Cashier","Received By","Received At","Total (₱)","Paid (₱)","Change (₱)"]],
          body: rows,
          styles:{ fontSize:9 },
          headStyles:{ fillColor:[33,150,243] }
        });
        const finalY = doc.lastAutoTable.finalY || 80;
        doc.setFontSize(12);
        doc.text(`Grand Total: ₱${Number(res.total_sum||0).toFixed(2)}`,40,finalY+24);
        doc.save(`report_${this.date_start||'all'}_${this.date_end||'all'}.pdf`);
      } catch(e){
        Swal.fire('Error', e || 'Failed to export PDF', 'error');
      }
    }
  }
}
</script>
</body>
</html>
