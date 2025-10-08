@extends('admin.layouts.app')

@section('content')
<div class="container-xxl">

    <!-- Trigger Add User Modal -->
    <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addUserModal">
        Add New User
    </button>

    <!-- Users DataTable -->
    <div class="card">
        <h5 class="card-header">Users List</h5>
        <div class="card-datatable">
            <table class="table table-bordered" id="users-table">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Wallet</th>
                        <th>Role</th>
                        <th>Gender</th>
                        <th>Posts</th>
                        <th>Reels</th>
                        <th>Followers</th>
                        <th>Following</th>
                        <th>Views</th>
                        <th>Likes</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr data-user-id="{{ $user->id }}">
                        <td>
                            @if($user->photo)
                                <img src="{{ asset('uploads/'.$user->photo) }}" alt="Photo" class="rounded-circle" width="50">
                            @else
                                <span class="avatar-initial rounded-circle bg-warning">{{ substr($user->name,0,2) }}</span>
                            @endif
                        </td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->phone }}</td>
                        <td>₹{{ number_format($user->wallet, 0, '', ',') }}</td>
                        <td>{{ ucfirst($user->role) }}</td>
                        <td>{{ ucfirst($user->gender) }}</td>
                        <td>{{ $user->posts_count }}</td>
                        <td>{{ $user->reels_count }}</td>
                        <td>{{ $user->followers_count }}</td>
                        <td>{{ $user->following_count }}</td>
                        <td>{{ $user->total_views }}</td>
                        <td>{{ $user->total_likes }}</td>
                        <td>
                            <span
                                class="badge status-toggle {{ $user->is_blocked ? 'bg-danger' : 'bg-success' }}"
                                style="cursor:pointer;"
                                data-user-id="{{ $user->id }}"
                            >
                                {{ $user->is_blocked ? 'Blocked' : 'Active' }}
                            </span>
                        </td>
                        <td style="white-space: nowrap;">
                            <button
                                class="btn btn-sm btn-info update-wallet-btn"
                                data-user-id="{{ $user->id }}"
                                data-bs-toggle="modal"
                                data-bs-target="#UpdateWalletUserModal"
                            >
                                Add Amount
                            </button>
                            <a href="/admin/users/{{$user->id}}" class="btn btn-sm btn-info">View</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form id="addUserForm" enctype="multipart/form-data">
        @csrf
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nickname</label>
                        <input type="text" name="nickname" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-select" required>
                            <option value="">Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Photo</label>
                        <input type="file" name="photo" class="form-control" required>
                    </div>
                    {{-- <div class="col-md-6">
                        <label class="form-label">Primary Language</label>
                        <input type="text" name="primary_language" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Secondary Language</label>
                        <input type="text" name="secondary_language" class="form-control" required>
                    </div> --}}
                    <div class="col-md-6">
                        <label class="form-label">DOB</label>
                        <input type="date" name="dob" class="form-control" required>
                    </div>

                    <!-- Wallet Input with Live ₹ Preview -->
                    <div class="col-md-6">
                        <label class="form-label">Wallet</label>
                        <input type="text" name="wallet" id="walletInput" class="form-control" required placeholder="Enter amount">
                        <small id="walletPreview" class="text-success fw-bold d-block mt-1">Amount: ₹0</small>
                    </div>

                    {{-- <div class="col-md-6">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="">Select Role</option>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div> --}}
                    <div class="col-md-6">
                        <label class="form-label">Rate (JSON)</label>
<input type="text" id="rate_input" class="form-control" placeholder="Enter rate like 1,3,4">
<input type="hidden" id="rate" name="rate">                    </div>
                    {{-- <div class="col-md-6">
                        <label class="form-label">Latitude</label>
                        <input type="text" name="lat" class="form-control" required>
                    </div> --}}
                    {{-- <div class="col-md-6">
                        <label class="form-label">Longitude</label>
                        <input type="text" name="long" class="form-control" required>
                    </div> --}}
                    <div class="col-md-6">
                        <label class="form-label">Audio Verify</label>
                        <select name="audio_verify" class="form-select" required>
                            <option value="0">No</option>
                            <option value="1">Yes</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Selfie Verify</label>
                        <select name="selfie_verify" class="form-select" required>
                            <option value="0">No</option>
                            <option value="1">Yes</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Add User</button>
            </div>
        </div>
    </form>
  </div>
</div>

{{-- Update Wallet Modal --}}
<div class="modal fade" id="UpdateWalletUserModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form id="UpdateWalletForm">
        @csrf
        <input type="hidden" name="user_id" id="walletUserId" />
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Wallet</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Amount</label>
                        <input type="number" name="amount" class="form-control" required min="0" placeholder="Enter amount to add">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Add Amount</button>
            </div>
        </div>
    </form>
  </div>
</div>
@endsection

@section('scripts')

<script>
$(document).ready(function(){

    // Initialize DataTable
    // $('#users-table').DataTable();

    $('#users-table').DataTable({
        "order": [[10, "desc"]],
        "pageLength": 10,
        "lengthMenu": [5, 10, 25, 50, 100]
    });

    // Wallet live input formatting (₹ prefix + preview)
    $('#walletInput').on('input', function() {
        let raw = $(this).val().replace(/[^\d]/g, '');
        if (raw === '') {
            $(this).val('');
            $('#walletPreview').text('Amount: ₹0');
            return;
        }
        let formatted = parseInt(raw).toLocaleString('en-IN');
        $(this).val('₹' + formatted);
        $('#walletPreview').text('Amount: ₹' + formatted);
    });

    // Add User AJAX submit
    $('#addUserForm').on('submit', function(e) {
        e.preventDefault();

        let formData = new FormData(this);


 let raw = $('#rate_input').val().trim();
    let arr = raw.split(',').map(v => Number(v.trim())).filter(v => !isNaN(v));
    let rateJson = JSON.stringify(arr);
    formData.set('rate', rateJson);

    let walletVal = $('#walletInput').val().replace(/[^\d]/g, '');
    formData.set('wallet', walletVal);


        // formData.set('wallet', walletVal);

        $.ajax({
            url: "{{ route('admin.users.store') }}",
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if(response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        timer: 2500,
                        showConfirmButton: false
                    });
                    $('#addUserModal').modal('hide');
                    $('#addUserForm')[0].reset();
                    $('#walletPreview').text('Amount: ₹0');
                    setTimeout(() => location.reload(), 1500);
                }
            },
            error: function(xhr) {
                let errorText = '';
                    $('#addUserModal').modal('hide');

                if(xhr.responseJSON && xhr.responseJSON.errors) {
                    $.each(xhr.responseJSON.errors, function(key, errors){
                        errorText += errors.join('\n') + '\n';
                    });
                } else if(xhr.responseJSON && xhr.responseJSON.message) {
                    errorText = xhr.responseJSON.message;
                } else {
                    errorText = 'An error occurred. Please try again.';
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: errorText
                });
            }
        });
    });

    // Open Update Wallet Modal and set user id
    $('.update-wallet-btn').on('click', function() {
        let userId = $(this).data('user-id');
        $('#walletUserId').val(userId);
        $('#UpdateWalletForm')[0].reset();
    });

    // Update Wallet AJAX submit
    $('#UpdateWalletForm').on('submit', function(e) {
        e.preventDefault();

        let userId = $('#walletUserId').val();
        let amount = $(this).find('input[name="amount"]').val();

        $.ajax({
            url: "{{ url('admin/users') }}/" + userId + "/updatewallet",
            method: 'POST',
            data: {
                _token: "{{ csrf_token() }}",
                amount: amount
            },
            success: function(response) {
                if(response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                    $('#UpdateWalletUserModal').modal('hide');
                    setTimeout(() => location.reload(), 1000);
                }
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to update wallet.'
                });
            }
        });
    });

    // Toggle Block/Unblock User Status on badge click
    $('.status-toggle').on('click', function() {
        let badge = $(this);
        let userId = badge.data('user-id');

        $.ajax({
            url: "{{ url('admin/users') }}/" + userId + "/status",
            method: 'POST',
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                if(response.success) {
                    if(response.is_blocked) {
                        badge.removeClass('bg-success').addClass('bg-danger').text('Blocked');
                    } else {
                        badge.removeClass('bg-danger').addClass('bg-success').text('Active');
                    }
                    Swal.fire({
                        icon: 'success',
                        title: 'Status Updated',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to update user status.'
                });
            }
        });
    });

});
</script>
@endsection
