<x-admin>
    @section('title', 'Create Reference')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Create Reference</h3>
            <div class="card-tools"><a href="{{ route('admin.reference.index') }}" class="btn btn-sm btn-dark">Back</a></div>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.reference.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="Class" class="form-label">Class:*</label>
                            <input type="text" class="form-control" name="class" required
                                value="{{ old('class') }}">
                                <x-error>class</x-error>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="Module" class="form-label">Module:*</label>
                            <input type="text" class="form-control" name="module" required
                                value="{{ old('module') }}">
                                <x-error>module</x-error>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="Description" class="form-label">Value:*</label>
                            <input type="text" class="form-control" name="description" required>
                            <x-error>description</x-error>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="float-right">
                            <button class="btn btn-primary" type="submit">Save</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-admin>
