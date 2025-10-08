@extends('admin.layouts.app')

@section('content')
<div class="container-xxl">
    <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addSettingModal">
        Add New Setting
    </button>

    <div class="card">
        <h5 class="card-header">General Settings</h5>
        <div class="card-datatable">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Key</th>
                        <th>Value</th>
                        <th>Type</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($settings as $setting)
                    <tr>
                        <td>{{ $setting->key }}</td>
                        <td>
                            @if($setting->type === 'image')
                                <img src="{{ asset($setting->value) }}" alt="Setting Image" width="80">
                            @elseif($setting->type === 'array')
                                {{ implode(', ', json_decode($setting->value, true) ?? []) }}
                            @else
                                {{ $setting->value }}
                            @endif
                        </td>
                        <td>{{ ucfirst($setting->type) }}</td>
                        <td>
                            <button class="btn btn-sm btn-primary edit-setting-btn"
                                data-id="{{ $setting->id }}"
                                data-key="{{ $setting->key }}"
                                data-type="{{ $setting->type }}"
                                data-value="{{ $setting->value }}"
                                data-bs-toggle="modal"
                                data-bs-target="#editSettingModal">
                                Edit
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addSettingModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form id="addSettingForm" enctype="multipart/form-data">
        @csrf
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Setting</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label>Key</label>
                    <input type="text" name="key" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label>Type</label>
                    <select name="type" id="typeSelect" class="form-select" required>
                        <option value="text">Text</option>
                        <option value="image">Image</option>
                        <option value="array">Array</option>
                    </select>
                </div>
                <div class="col-md-12" id="valueInputContainer">
                    <label>Value</label>
                    <input type="text" name="value" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary">Save</button>
            </div>
        </div>
    </form>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editSettingModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form id="editSettingForm" enctype="multipart/form-data">
        @csrf
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Setting</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <input type="hidden" name="setting_id" id="editSettingId">
                <div class="col-md-6">
                    <label>Key</label>
                    <input type="text" id="editKey" class="form-control" readonly>
                </div>
                <div class="col-md-6">
                    <label>Type</label>
                    <select name="type" id="editType" class="form-select" required>
                        <option value="text">Text</option>
                        <option value="image">Image</option>
                        <option value="array">Array</option>
                    </select>
                </div>
                <div class="col-md-12" id="editValueContainer">
                    <label>Value</label>
                    <input type="text" name="value" id="editValue" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary">Update</button>
            </div>
        </div>
    </form>
  </div>
</div>

@endsection

@section('scripts')
<script>
$(document).ready(function(){

    // Toggle input based on type
    $('#typeSelect').on('change', function() {
        const type = $(this).val();
        if (type === 'image') {
            $('#valueInputContainer').html('<label>Value</label><input type="file" name="value" class="form-control" required>');
        } else {
            $('#valueInputContainer').html('<label>Value</label><input type="text" name="value" class="form-control" required>');
        }
    });

    // Add Setting
    $('#addSettingForm').submit(function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        $.ajax({
            url: "{{ route('admin.settings.store') }}",
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                Swal.fire('Success', res.message, 'success');
                $('#addSettingModal').modal('hide');
                setTimeout(() => location.reload(), 1000);
            },
            error: function(xhr) {
                Swal.fire('Error', xhr.responseJSON.message || 'Validation failed', 'error');
            }
        });
    });

    // Fill Edit Modal
    $('.edit-setting-btn').on('click', function() {
        $('#editSettingId').val($(this).data('id'));
        $('#editKey').val($(this).data('key'));
        $('#editType').val($(this).data('type'));

        let type = $(this).data('type');
        let value = $(this).data('value');

        if (type === 'image') {
            $('#editValueContainer').html('<label>Value</label><input type="file" name="value" class="form-control">');
        } else {
            $('#editValueContainer').html('<label>Value</label><input type="text" name="value" id="editValue" value="'+ value +'" class="form-control">');
        }
    });

    // Update Setting
    $('#editSettingForm').submit(function(e) {
        e.preventDefault();
        let id = $('#editSettingId').val();
        let formData = new FormData(this);
        $.ajax({
            url: "/admin/settings/" + id + "/update",
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                Swal.fire('Updated', res.message, 'success');
                $('#editSettingModal').modal('hide');
                setTimeout(() => location.reload(), 1000);
            },
            error: function(xhr) {
                Swal.fire('Error', xhr.responseJSON.message || 'Update failed', 'error');
            }
        });
    });

});
</script>
@endsection
