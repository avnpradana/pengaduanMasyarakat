@extends('layout')
@section('konten')
<div class="content">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div class="page-title">
            <h4>Pengaduan</h4>
            <h6>Kelola Pengaduan Masyarakat</h6>
        </div>
        <div class="page-btn">
            <a href="#" class="btn btn-added" data-bs-toggle="modal" data-bs-target="#add-report">
                <i data-feather="plus-circle" class="me-2"></i>Add New Report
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
                            <th>User</th>
                            <th>Kategori</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Photo</th>
                            <th>Status</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reports as $index => $report)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $report->user->name }}</td>
                            <td>{{ $report->category->name ?? '-' }}</td>
                            <td>{{ $report->title }}</td>
                            <td>{{ Str::limit($report->description,50) }}</td>
                            <td>
                                @if($report->photo)
                                <img src="{{ asset('storage/' . $report->photo) }}" width="60" class="rounded">
                                @else
                                -
                                @endif
                            </td>
                            <td>
                                @if($report->status == 'menunggu')
                                <span class="badge rounded-pill text-dark"
                                    style="background-color: #ffc107; padding: 5px 10px;">Menunggu</span>
                                @elseif($report->status == 'diproses')
                                <span class="badge rounded-pill text-white"
                                    style="background-color: #0d6efd; padding: 5px 10px;">Diproses</span>
                                @else
                                <span class="badge rounded-pill text-white"
                                    style="background-color: #198754; padding: 5px 10px;">Selesai</span>
                                @endif
                            </td>

                            <td>{{ $report->created_at->format('d M Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Report Modal -->
<div class="modal fade" id="add-report">
    <div class="modal-dialog modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="content">
                <div class="modal-header border-0 custom-modal-header">
                    <h4>Add Pengaduan</h4>
                    <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body custom-modal-body">
                    <form action="{{ route('admin.reports.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-2">
                            <label>Kategori</label>
                            <select name="category_id" class="form-control" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label>Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label>Description</label>
                            <textarea name="description" class="form-control" required></textarea>
                        </div>
                        <div class="mb-2">
                            <label>Photo (optional)</label>
                            <input type="file" name="photo" class="form-control" accept="image/*">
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
