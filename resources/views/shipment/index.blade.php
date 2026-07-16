<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="card shadow-lg p-3">
        <div class="mb-3">
            <a class="btn btn-primary" href="{{ route('shipment.create') }}" role="button">Buat Pengiriman</a>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped w-100" id="data-table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">No. Resi</th>
                        <th scope="col">Pengirim</th>
                        <th scope="col">Penerima</th>
                        <th scope="col">Layanan</th>
                        <th scope="col">Total Biaya</th>
                        <th scope="col">Status</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($shipments as $shipment)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><span class="badge bg-secondary fs-6">{{ $shipment->tracking_number }}</span></td>
                            <td>{{ $shipment->sender->name }}</td>
                            <td>{{ $shipment->receiver->name }}</td>
                            <td>{{ $shipment->service->service_name }}</td>
                            <td>Rp {{ number_format($shipment->total_cost, 0, ',', '.') }}</td>
                            <td>
                                @if($shipment->current_status == 'Pending')
                                    <span class="badge bg-warning text-dark">{{ $shipment->current_status }}</span>
                                @elseif($shipment->current_status == 'Delivered')
                                    <span class="badge bg-success">{{ $shipment->current_status }}</span>
                                @elseif($shipment->current_status == 'Cancelled')
                                    <span class="badge bg-danger">{{ $shipment->current_status }}</span>
                                @else
                                    <span class="badge bg-info text-dark">{{ $shipment->current_status }}</span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                <button type="button" class="btn btn-info btn-sm btn-detail"
                                    data-route="{{ route('shipment.show', $shipment) }}">
                                    <i class='bx bx-show'></i>
                                </button>
                                <a href="{{ route('shipment.label', $shipment) }}" target="_blank" class="btn btn-secondary btn-sm">
                                    <i class='bx bx-printer'></i>
                                </a>
                                <a href="{{ route('shipment.edit', $shipment) }}" class="btn btn-warning btn-sm">
                                    <i class='bx bx-edit-alt'></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete" data-bs-toggle="modal"
                                    data-bs-target="#deleteModal" data-route="{{ route('shipment.destroy', $shipment) }}">
                                    <i class='bx bx-trash'></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @push('modals')
        <div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5">Detail Pengiriman</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="modal-detail">
                        ...
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endpush
    @push('scripts')
        <script>
            $('#data-table').on('click', '.btn-delete', function() {
                $('#form-delete').attr('action', $(this).data('route'))
            })
            $('#data-table').on('click', '.btn-detail', function() {
                Swal.fire({
                    title: 'Memuat...', text: 'Mohon tunggu sebentar', allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });
                $('#modal-detail').load($(this).data('route'), function(response, status, xhr) {
                    if (status == "success") {
                        setTimeout(() => { Swal.close(); $('#detailModal').modal('show'); }, 1000);
                    } else {
                        Swal.fire({ title: "Error", text: "Gagal memuat data", icon: "error" });
                    }
                });
            })
        </script>
    @endpush
</x-app>
