@extends('layout')
@section('konten')
<div class="content">
    <div class="page-header">
        <div class="add-item d-flex">
            <div class="page-title">
                <h4>MasyarakatList</h4>
                <h6>Manage Your Masyarakat</h6>
            </div>
        </div>
        <div class="page-btn">
            <a href="#" class="btn btn-added" data-bs-toggle="modal" data-bs-target="#add-units">
                <i data-feather="plus-circle" class="me-2"></i>Add New Masyarakat
            </a>
        </div>
    </div>

    <div class="card table-list-card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th class="no-sort">
                                <label class="checkboxs">
                                    <input type="checkbox" id="select-all">
                                    <span class="checkmarks"></span>
                                </label>
                            </th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Created On</th>
                            <th class="no-sort">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        @if($user->role === 'masyarakat')
                        <tr>
                            <td>
                                <label class="checkboxs">
                                    <input type="checkbox">
                                    <span class="checkmarks"></span>
                                </label>
                            </td>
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
                                <div class="edit-delete-action">
                                    <a class="me-2 p-2 mb-0" data-bs-toggle="modal"
                                        data-bs-target="#edit-units-{{ $user->id }}">
                                        <i data-feather="edit" class="feather-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.masyarakat.destroy', $user->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('Hapus Masyarakat?')">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="add-units">
    <div class="modal-dialog modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="page-wrapper-new p-0">
                <div class="content">
                    <div class="modal-header border-0 custom-modal-header">
                        <div class="page-title">
                            <h4>Add User</h4>
                        </div>
                        <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body custom-modal-body">
                        <form action="{{ route('admin.masyarakat.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <!-- Avatar Upload -->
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

                                <div class="col-lg-6">
                                    <label>Name</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="col-lg-6">
                                    <label>Phone</label>
                                    <input type="text" name="phone" class="form-control">
                                </div>
                                <div class="col-lg-12">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                                <div class="col-lg-6">
                                    <label>Password</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                                <div class="col-lg-6">
                                    <label>Confirm Password</label>
                                    <input type="password" name="password_confirmation" class="form-control" required>
                                </div>
                                <div class="col-lg-12">
                                    <label>Address</label>
                                    <textarea name="address" class="form-control"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer-btn mt-3">
                                <button type="button" class="btn btn-cancel me-2"
                                    data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-submit">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
@foreach($users as $user)
<div class="modal fade" id="edit-units-{{ $user->id }}">
    <div class="modal-dialog modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="page-wrapper-new p-0">
                <div class="content">
                    <div class="modal-header border-0 custom-modal-header">
                        <div class="page-title">
                            <h4>Edit User</h4>
                        </div>
                        <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body custom-modal-body">
                        <form action="{{ route('admin.masyarakat.update', $user->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <!-- Avatar Upload -->
                                <div class="col-lg-12 mb-3">
                                    <label>Avatar</label>
                                    <div class="profile-pic-upload">
                                        <div class="profile-pic" id="edit-avatar-preview-{{ $user->id }}">
                                            @if($user->avatar)
                                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar"
                                                class="img-fluid">
                                            @else
                                            <span><i data-feather="plus-circle"></i> Profile Photo</span>
                                            @endif
                                        </div>
                                        <input type="file" name="avatar" class="form-control edit-avatar"
                                            data-preview="edit-avatar-preview-{{ $user->id }}" accept="image/*">
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <label>Name</label>
                                    <input type="text" name="name" class="form-control" value="{{ $user->name }}"
                                        required>
                                </div>
                                <div class="col-lg-6">
                                    <label>Phone</label>
                                    <input type="text" name="phone" class="form-control" value="{{ $user->phone }}">
                                </div>
                                <div class="col-lg-12">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control" value="{{ $user->email }}"
                                        required>
                                </div>
                                <div class="col-lg-6">
                                    <label>Password</label>
                                    <input type="password" name="password" class="form-control"
                                        placeholder="Kosongkan jika tidak diganti">
                                </div>
                                <div class="col-lg-6">
                                    <label>Confirm Password</label>
                                    <input type="password" name="password_confirmation" class="form-control"
                                        placeholder="Kosongkan jika tidak diganti">
                                </div>
                                <div class="col-lg-12">
                                    <label>Address</label>
                                    <textarea name="address" class="form-control">{{ $user->address }}</textarea>
                                </div>
                            </div>
                            <div class="modal-footer-btn mt-3">
                                <button type="button" class="btn btn-cancel me-2"
                                    data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-submit">Submit</button>
                            </div>
                        </form>
                    </div>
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
                reader.onload = function (e) {
                    addPreview.innerHTML = `<img src="${e.target.result}" class="img-fluid">`;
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
                            `<img src="${ev.target.result}" class="img-fluid">`;
                    }
                    reader.readAsDataURL(file);
                }
            });
        });
    });

</script>
@endsection
