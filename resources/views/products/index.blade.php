@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Laravel AJAX CRUD With Shimmer Loader</h2>
    </div>

    <div id="messageArea"></div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div id="formArea">
                @include('products.partials.form', ['product' => $product])
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-md-5">
                            <input type="text" id="search" class="form-control" placeholder="Search by name or category">
                        </div>

                        <div class="col-md-4">
                            <select id="status" class="form-select">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <button type="button" class="btn btn-secondary w-100" id="resetFilter">Reset</button>
                        </div>
                    </div>
                </div>
            </div>

            <div id="tableSection">
                <div id="shimmerArea" style="display: none;">
                    @include('products.partials.shimmer')
                </div>

                <div id="tableArea">
                    @include('products.partials.table', ['products' => $products])
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const indexUrl = @json(route('products.index'));
    const createUrl = @json(route('products.create'));
    const csrfToken = @json(csrf_token());

    function showMessage(message, type = 'success') {
        $('#messageArea').html(`
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);

        setTimeout(function () {
            $('#messageArea').html('');
        }, 3000);
    }

    function showValidationErrors(xhr) {
        let html = '<div class="alert alert-danger"><ul class="mb-0">';

        if (xhr.responseJSON && xhr.responseJSON.errors) {
            $.each(xhr.responseJSON.errors, function (key, value) {
                html += `<li>${value[0]}</li>`;
            });
        } else {
            html += `<li>Something went wrong.</li>`;
        }

        html += '</ul></div>';
        $('#formErrors').html(html);
    }

    function showShimmer() {
        $('#tableArea').hide();
        $('#shimmerArea').show();
    }

    function hideShimmer() {
        $('#shimmerArea').hide();
        $('#tableArea').show();
    }

    function loadTable() {
        $.ajax({
            url: indexUrl,
            type: 'GET',
            data: {
                search: $('#search').val(),
                status: $('#status').val()
            },
            beforeSend: function () {
                showShimmer();
            },
            success: function (response) {
                $('#tableArea').html(response);
            },
            complete: function () {
                hideShimmer();
            }
        });
    }

    function loadCreateForm() {
        $.ajax({
            url: createUrl,
            type: 'GET',
            success: function (response) {
                $('#formArea').html(response);
            }
        });
    }

    // Search
    $(document).on('keyup', '#search', function () {
        loadTable();
    });

    // Filter
    $(document).on('change', '#status', function () {
        loadTable();
    });

    // Reset
    $(document).on('click', '#resetFilter', function () {
        $('#search').val('');
        $('#status').val('');
        loadTable();
    });

    // Create + Update
    $(document).on('submit', '#productForm', function (e) {
        e.preventDefault();

        $('#formErrors').html('');

        let form = this;
        let formData = new FormData(form);
        let actionUrl = $(form).attr('action');

        $.ajax({
            url: actionUrl,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                showMessage(response.message, 'success');
                loadTable();
                loadCreateForm();
            },
            error: function (xhr) {
                showValidationErrors(xhr);
            }
        });
    });

    // Edit
    $(document).on('click', '.editBtn', function () {
        let id = $(this).data('id');

        $.ajax({
            url: '/products/' + id + '/edit',
            type: 'GET',
            success: function (response) {
                $('#formArea').html(response);

                $('html, body').animate({
                    scrollTop: $('#formArea').offset().top - 20
                }, 300);
            }
        });
    });

    // Cancel edit
    $(document).on('click', '#cancelEdit', function () {
        loadCreateForm();
    });

    // Delete
    $(document).on('click', '.deleteBtn', function () {
        if (!confirm('Are you sure you want to delete this product?')) {
            return;
        }

        let id = $(this).data('id');

        $.ajax({
            url: '/products/' + id,
            type: 'POST',
            data: {
                _token: csrfToken,
                _method: 'DELETE'
            },
            success: function (response) {
                showMessage(response.message, 'danger');
                loadTable();
                loadCreateForm();
            }
        });
    });
</script>
@endpush