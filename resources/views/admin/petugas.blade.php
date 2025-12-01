@extends('layout')
@section('konten')
<div class="content">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div class="page-title">
            <h4>Petugas List</h4>
            <h6>Manage Your Petugas</h6>
        </div>
        <div class="page-btn">
            <a href="#" class="btn btn-added" data-bs-toggle="modal" data-bs-target="#add-petugas">
                <i data-feather="plus-circle" class="me-2"></i>Add New Petugas
            </a>
        </div>
    </div>

    <div class="card table-list-card mt-3">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th class="no-sort">#</th>
                            <th>User</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Created On</th>
                            <th class="no-sort">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $index => $user)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="userimgname">
                                    <a href="javascript:void(0);" class="userslist-img bg-img">
                                        @if($user->avatar)
                                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar">
                                        @else
                                        <img src="assets/img/users/user-23.jpg" alt="product">
                                        @endif
                                    </a>
                                    <div>
                                        <a href="javascript:void(0);">{{ $user->name }}</a>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $user->phone }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ ucfirst($user->role) }}</td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                            <td class="action-table-data">
                                <a class="me-2 p-2 mb-0" data-bs-toggle="modal"
                                    data-bs-target="#edit-petugas-{{ $user->id }}">
                                    <i data-feather="edit" class="feather-edit"></i>
                                </a>
                                <form action="{{ route('admin.petugas.destroy', $user->id) }}" method="POST"
                                    class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger"
                                        onclick="return confirm('Hapus Petugas?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Petugas Modal -->
<div class="modal fade" id="add-petugas">
    <div class="modal-dialog modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="content">
                <div class="modal-header border-0 custom-modal-header">
                    <h4>Add Petugas</h4>
                    <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body custom-modal-body">
                    <form action="{{ route('admin.petugas.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-lg-12 mb-3">
                                <label>Avatar</label>
                                <div class="profile-pic-upload">
                                    <div class="profile-pic" id="add-avatar-preview">
                                        <span><i data-feather="plus-circle"></i> Profile Photo</span>
                                    </div>
                                    <input type="file" name="avatar" id="add-avatar" class="form-control"
                                        accept="image/*">
                                </div>
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>Phone</label>
                                <input type="text" name="phone" class="form-control">
                            </div>
                            <div class="col-lg-12 mb-2">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>Confirm Password</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                            <div class="col-lg-12 mb-2">
                                <label>Address</label>
                                <textarea name="address" class="form-control"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer-btn mt-3">
                            <button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Petugas Modals -->
@foreach($users as $user)
<div class="modal fade" id="edit-petugas-{{ $user->id }}">
    <div class="modal-dialog modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="content">
                <div class="modal-header border-0 custom-modal-header">
                    <h4>Edit Petugas</h4>
                    <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body custom-modal-body">
                    <form action="{{ route('admin.petugas.update', $user->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf @method('PUT')
                        <div class="row">
                            <div class="col-lg-12 mb-3">
                                <label>Avatar</label>
                                <div class="profile-pic-upload">
                                    <div class="profile-pic" id="edit-avatar-preview-{{ $user->id }}">
                                        @if($user->avatar)
                                        <img src="{{ asset('storage/' . $user->avatar) }}"
                                            class="img-fluid rounded-circle" width="60">
                                        @else
                                        <span><i data-feather="plus-circle"></i> Profile Photo</span>
                                        @endif
                                    </div>
                                    <input type="file" name="avatar" class="form-control edit-avatar"
                                        data-preview="edit-avatar-preview-{{ $user->id }}" accept="image/*">
                                </div>
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>Name</label>
                                <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>Phone</label>
                                <input type="text" name="phone" class="form-control" value="{{ $user->phone }}">
                            </div>
                            <div class="col-lg-12 mb-2">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" value="{{ $user->email }}"
                                    required>
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control"
                                    placeholder="Kosongkan jika tidak diganti">
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>Confirm Password</label>
                                <input type="password" name="password_confirmation" class="form-control"
                                    placeholder="Kosongkan jika tidak diganti">
                            </div>
                            <div class="col-lg-12 mb-2">
                                <label>Address</label>
                                <textarea name="address" class="form-control">{{ $user->address }}</textarea>
                            </div>
                        </div>
                        <div class="modal-footer-btn mt-3">
                            <button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const addAvatar = document.getElementById('add-avatar');
        const addPreview = document.getElementById('add-avatar-preview');
        addAvatar ? .addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (ev) {
                    addPreview.innerHTML =
                        `<img src="${ev.target.result}" class="img-fluid rounded-circle" width="60">`;
                }
                reader.readAsDataURL(file);
            }
        });

        document.querySelectorAll('.edit-avatar').forEach(input => {
            input.addEventListener('change', function (e) {
                const file = e.target.files[0];
                const previewId = e.target.dataset.preview;
                const preview = document.getElementById(previewId);
                if (file && preview) {
                    const reader = new FileReader();
                    reader.onload = function (ev) {
                        preview.innerHTML =
                            `<img src="${ev.target.result}" class="img-fluid rounded-circle" width="60">`;
                    }
                    reader.readAsDataURL(file);
                }
            });
        });
    });

</script>
@endsection
