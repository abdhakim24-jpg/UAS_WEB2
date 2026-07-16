<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>
    
    <div class="row">
        <div class="col-md-5">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-upc-scan"></i> Barcode Scanner</h5>
                </div>
                <div class="card-body p-4 text-center">
                    <p class="text-muted">Arahkan kursor ke dalam kotak di bawah ini, lalu pindai *barcode* pada label menggunakan alat *scanner*. Resi akan otomatis masuk ke dalam antrean.</p>
                    <input type="text" id="barcode-input" class="form-control form-control-lg text-center fw-bold text-primary mb-3" placeholder="Pindai atau ketik No. Resi..." style="font-size: 24px;" autofocus>
                    
                    <div class="d-grid">
                        <button type="button" id="btn-add" class="btn btn-secondary"><i class="bi bi-plus-lg"></i> Tambahkan Manual</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card shadow-lg border-success">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-list-check"></i> Antrean Mass Update</h5>
                    <span class="badge bg-light text-success rounded-pill" id="queue-count">0 Resi</span>
                </div>
                <div class="card-body p-3">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Status Baru Untuk Antrean:</label>
                        <select id="bulk-status" class="form-select form-select-lg border-success">
                            <option value="In Transit">In Transit (Dalam Perjalanan)</option>
                            <option value="Delivered">Delivered (Tiba di Tujuan)</option>
                            <option value="Processing">Processing (Sedang Diproses)</option>
                        </select>
                    </div>

                    <ul class="list-group mb-3" id="scan-list" style="max-height: 250px; overflow-y: auto;">
                        <li class="list-group-item text-center text-muted" id="empty-state">
                            Belum ada resi yang dipindai.
                        </li>
                    </ul>

                    <div class="d-grid">
                        <button type="button" id="btn-process" class="btn btn-success btn-lg" disabled>
                            <i class="bi bi-lightning-charge"></i> Proses Semua Resi
                        </button>
                    </div>
                    <div id="response-message" class="mt-2 text-center fw-bold"></div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const input = document.getElementById('barcode-input');
            const btnAdd = document.getElementById('btn-add');
            const list = document.getElementById('scan-list');
            const emptyState = document.getElementById('empty-state');
            const countBadge = document.getElementById('queue-count');
            const btnProcess = document.getElementById('btn-process');
            const bulkStatus = document.getElementById('bulk-status');
            const responseMsg = document.getElementById('response-message');
            
            let queue = [];

            function addResi(resi) {
                resi = resi.trim().toUpperCase();
                if(!resi) return;
                
                if(queue.includes(resi)) {
                    // flash red to indicate duplicate
                    input.classList.add('is-invalid');
                    setTimeout(() => input.classList.remove('is-invalid'), 500);
                    input.value = '';
                    return;
                }

                queue.push(resi);
                input.value = '';
                renderQueue();
            }

            function renderQueue() {
                if(queue.length > 0) {
                    if(emptyState) emptyState.style.display = 'none';
                    list.innerHTML = '';
                    queue.forEach((r, index) => {
                        const li = document.createElement('li');
                        li.className = 'list-group-item d-flex justify-content-between align-items-center';
                        li.innerHTML = `<strong>${r}</strong> <button type="button" class="btn btn-sm btn-outline-danger btn-remove" data-index="${index}"><i class="bi bi-trash"></i></button>`;
                        list.appendChild(li);
                    });
                } else {
                    list.innerHTML = '<li class="list-group-item text-center text-muted" id="empty-state">Belum ada resi yang dipindai.</li>';
                }

                countBadge.textContent = `${queue.length} Resi`;
                btnProcess.disabled = queue.length === 0;

                // Bind remove buttons
                document.querySelectorAll('.btn-remove').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const idx = this.getAttribute('data-index');
                        queue.splice(idx, 1);
                        renderQueue();
                    });
                });
            }

            input.addEventListener('keypress', function(e) {
                if(e.key === 'Enter') {
                    e.preventDefault();
                    addResi(this.value);
                }
            });

            btnAdd.addEventListener('click', function() {
                addResi(input.value);
            });

            btnProcess.addEventListener('click', function() {
                if(queue.length === 0) return;
                
                btnProcess.disabled = true;
                btnProcess.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Memproses...';
                responseMsg.innerHTML = '';
                responseMsg.className = 'mt-2 text-center fw-bold';

                fetch("{{ route('scanner.process') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        tracking_numbers: queue.join(','),
                        status: bulkStatus.value
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        responseMsg.classList.add('text-success');
                        responseMsg.innerText = data.message;
                        queue = [];
                        renderQueue();
                    } else {
                        responseMsg.classList.add('text-danger');
                        responseMsg.innerText = "Gagal memproses resi.";
                    }
                })
                .catch(error => {
                    responseMsg.classList.add('text-danger');
                    responseMsg.innerText = "Terjadi kesalahan koneksi.";
                })
                .finally(() => {
                    btnProcess.innerHTML = '<i class="bi bi-lightning-charge"></i> Proses Semua Resi';
                    input.focus();
                });
            });

            // Keep focus on input for scanner
            document.addEventListener('click', function(e) {
                if(e.target.tagName !== 'INPUT' && e.target.tagName !== 'BUTTON' && e.target.tagName !== 'SELECT' && e.target.tagName !== 'A') {
                    input.focus();
                }
            });
        });
    </script>
    @endpush
</x-app>
