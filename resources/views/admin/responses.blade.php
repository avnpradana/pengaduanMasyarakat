@extends('layout')
@section('konten')
<div class="content">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div class="page-title">
            <h4>Tanggapan</h4>
            <h6>Kelola Tanggapan Pengaduan</h6>
        </div>
        <div class="page-btn">
            <a href="#" class="btn btn-added" data-bs-toggle="modal" data-bs-target="#add-response">
                <i data-feather="plus-circle" class="me-2"></i>Add New Response
            </a>
        </div>
    </div>

    <div class="card table-list-card mt-3">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Report Title</th>
                            <th>Admin</th>
                            <th>Message</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($responses as $index => $response)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $response->report->title ?? '-' }}</td>
                            <td>{{ $response->admin->name ?? '-' }}</td>
                            <td>{{ Str::limit($response->message,50) }}</td>
                            <td>{{ $response->created_at->format('d M Y H:i') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Response Modal -->
<div class="modal fade" id="add-response">
    <div class="modal-dialog modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="content">
                <div class="modal-header border-0 custom-modal-header">
                    <h4>Add Tanggapan</h4>
                    <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body custom-modal-body">
                    <form action="{{ route('admin.responses.store') }}" method="POST">
                        @csrf
                        <div class="mb-2">
                            <label>Report</label>
                            <select name="report_id" class="form-control" required>
                                <option value="">-- Pilih Pengaduan --</option>
                                @foreach(\App\Models\Report::where('status', '!=', 'selesai')->get() as $report)
                                    <option value="{{ $report->id }}">{{ $report->title }} ({{ ucfirst($report->status) }})</option>
                                @endforeach
                            </select>

                        </div>
                        <div class="mb-2">
                            <label>Message</label>
                            <textarea name="message" class="form-control" required></textarea>
                        </div>
                        <div class="mt-3 d-flex justify-content-end">
                            <button type="submit" class="btn btn-submit me-2">Submit</button>
                            <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
