<x-admin>
    @section('title', 'Edit Reference')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Edit Reference</h3>
            <div class="card-tools"><a href="{{ route('admin.reference.index') }}" class="btn btn-sm btn-dark">Back</a></div>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.reference.update',$reference) }}" method="POST">
                @method('PUT')
                @csrf
                <input type="hidden" name="id" value="{{ $reference->id }}">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="class" class="form-label">Class:*</label>
                            <input type="text" class="form-control" name="class" required
                                value="{{ $reference->Class }}">
                                <x-error>class</x-error>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="Module" class="form-label">Module:*</label>
                            <input type="text" class="form-control" name="module" required
                                value="{{ $reference->Module }}">
                                <x-error>module</x-error>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="Description" class="form-label">Description:*</label>
                            <input type="text" class="form-control" name="description" required
                                value="{{ $reference->Description }}">
                                <x-error>desription</x-error>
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
