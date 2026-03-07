@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 rounded-3">
                <div class="card-header bg-white border-bottom p-4">
                    <h4 class="mb-0">Button Loading States Demo</h4>
                    <p class="text-muted mb-0">All buttons automatically show loading states to prevent multiple submissions</p>
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="mb-3">Form Submissions</h5>
                            <form method="POST" action="{{ route('login') }}">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" placeholder="demo@example.com">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" class="form-control" placeholder="password">
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    Submit Form
                                </button>
                                <input type="submit" class="btn btn-success ms-2" value="Input Submit">
                            </form>
                        </div>
                        <div class="col-md-6">
                            <h5 class="mb-3">Action Buttons</h5>
                            <button class="btn btn-info me-2" onclick="alert('Action completed!')">
                                Simple Action
                            </button>
                            <button class="btn btn-warning me-2" onclick="setTimeout(() => alert('Delayed action!'), 2000)">
                                Delayed Action
                            </button>
                            <button class="btn btn-danger me-2" data-confirm="Are you sure you want to delete?">
                                Delete with Confirm
                            </button>
                            <button class="btn btn-secondary no-loading me-2">
                                No Loading State
                            </button>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="mb-3">Link Buttons</h5>
                            <a href="#" class="btn btn-outline-primary me-2" onclick="event.preventDefault(); alert('Link clicked!')">
                                Link Button
                            </a>
                            <a href="#" class="btn btn-outline-info me-2" onclick="event.preventDefault(); setTimeout(() => alert('Delayed link!'), 2000)">
                                Delayed Link
                            </a>
                        </div>
                        <div class="col-md-6">
                            <h5 class="mb-3">AJAX Example</h5>
                            <button class="btn btn-success" onclick="testAjax(this)">
                                Test AJAX Request
                            </button>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="row">
                        <div class="col-12">
                            <h5 class="mb-3">Features</h5>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    <strong>Form submissions:</strong> Submit buttons automatically show loading state
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    <strong>Action buttons:</strong> Click handlers show loading for 3 seconds fallback
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    <strong>Confirmation dialogs:</strong> data-confirm attribute works seamlessly
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    <strong>Opt-out:</strong> Add 'no-loading' class to disable loading state
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    <strong>AJAX helper:</strong> ajaxWithLoading() function for custom AJAX calls
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function testAjax(button) {
    ajaxWithLoading(button, '/test-endpoint', {
        method: 'POST',
        body: JSON.stringify({test: true}),
        onSuccess: function(data) {
            alert('AJAX request completed successfully!');
        },
        onError: function(error) {
            alert('AJAX request failed: ' + error.message);
        }
    });
}
</script>
@endsection
