function scanRFID() {
    const uid = document.getElementById('rfid-input').value.trim();
    if (!uid) return;

    fetch('/rfid/scan', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ uid: uid })
    })
    .then(res => res.json())
    .then(data => {
        const resultDiv = document.getElementById('rfid-result');
        resultDiv.style.display = 'block';

        if (data.status === 'valid') {
            resultDiv.style.background = '#d4edda';
            resultDiv.style.color = '#155724';
            resultDiv.style.border = '1px solid #c3e6cb';
            resultDiv.innerHTML = `
                <strong>✅ Member Valid!</strong><br>
                Nama: ${data.member.name}<br>
                UID: ${data.member.rfid_code}<br>
                Poin: ${data.member.points} Pts<br>
                Saldo: Rp ${parseInt(data.member.balance).toLocaleString('id-ID')}
            `;
        } else {
            resultDiv.style.background = '#f8d7da';
            resultDiv.style.color = '#721c24';
            resultDiv.style.border = '1px solid #f5c6cb';
            resultDiv.innerHTML = '<strong>❌ UID Tidak Dikenal!</strong> Member tidak ditemukan.';
        }
    });
}

function initPrintButton() {
    const btnPrint = document.querySelector('.btn-print');
    if (btnPrint) {
        btnPrint.onclick = function() {
            const rows = document.querySelectorAll('table tbody tr');
            let memberRows = '';
            rows.forEach(row => {
                const cols = row.querySelectorAll('td');
                if (cols.length >= 4) {
                    memberRows += `
                        <div style="margin:6px 0; padding-bottom:6px; border-bottom:1px dashed #ccc;">
                            <div style="display:flex; justify-content:space-between;">
                                <strong>${cols[0].innerText}</strong>
                                <span>${cols[1].innerText}</span>
                            </div>
                            <div style="display:flex; justify-content:space-between; margin-top:2px;">
                                <span>Poin</span><span>${cols[2].innerText}</span>
                            </div>
                            <div style="display:flex; justify-content:space-between;">
                                <span>Saldo</span><span>${cols[3].innerText}</span>
                            </div>
                        </div>`;
                }
            });

            const now = new Date();
            document.getElementById('struk-info').innerHTML = `
                <div style="display:flex; justify-content:space-between; margin:3px 0;">
                    <span>Tanggal</span>
                    <span>${now.toLocaleDateString('id-ID', {weekday:'long', year:'numeric', month:'long', day:'numeric'})}</span>
                </div>
                <div style="display:flex; justify-content:space-between; margin:3px 0;">
                    <span>Jam</span><span>${now.toLocaleTimeString('id-ID')}</span>
                </div>
            `;

            document.getElementById('struk-tbody').innerHTML = `
                <p style="font-weight:bold; margin-bottom:6px;">DATA MEMBER</p>
                ${memberRows}
            `;

            document.getElementById('modal-struk').style.display = 'flex';
        };
    }
}

function cetakStruk() {
    const kasir = document.getElementById('input-kasir').value || 'Admin';
    const now = new Date();

    const win = window.open('', '_blank', 'width=400,height=700');
    win.document.write(`
        <html>
        <head>
            <title>Struk AFTER 3PM</title>
            <style>
                * { margin:0; padding:0; box-sizing:border-box; }
                body { font-family:'Courier New',monospace; width:320px; margin:0 auto; padding:20px; font-size:11px; }
            </style>
        </head>
        <body>
            <div style="text-align:center; margin-bottom:10px;">
                <h2 style="font-size:20px; letter-spacing:3px;">AFTER 3PM</h2>
                <p>Jl. Cafe Street No. 3PM</p>
                <p>Telp: 021-XXXXXXXX</p>
            </div>
            <hr style="border-top:1px dashed #000; margin:10px 0;">
            <div style="display:flex; justify-content:space-between; margin:3px 0;">
                <span>Tanggal</span><span>${now.toLocaleDateString('id-ID')}</span>
            </div>
            <div style="display:flex; justify-content:space-between; margin:3px 0;">
                <span>Jam</span><span>${now.toLocaleTimeString('id-ID')}</span>
            </div>
            <div style="display:flex; justify-content:space-between; margin:3px 0;">
                <span>Kasir</span><span>${kasir}</span>
            </div>
            <hr style="border-top:1px dashed #000; margin:10px 0;">
            ${document.getElementById('struk-tbody').innerHTML}
            <hr style="border-top:1px dashed #000; margin:10px 0;">
            <div style="text-align:center;">
                <p>Terima kasih telah menjadi member</p>
                <p>AFTER 3PM CAFE</p>
                <p>Instagram: @after3pm</p>
            </div>
        </body>
        </html>
    `);
    win.document.close();
    win.focus();
    win.print();
}

initPrintButton();