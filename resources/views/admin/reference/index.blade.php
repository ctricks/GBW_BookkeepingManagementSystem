<x-admin>
    @section('title', 'Reference')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Reference Table</h3>
            <div class="card-tools"><a href="{{ route('admin.reference.create') }}" class="btn btn-sm btn-primary">Add</a></div>
        </div>
        <div class="card-body">
            <table class="table table-striped" id="referenceTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Class</th>
                        <th>Module</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Action</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $reference)
                        <tr>
                            <td>{{ $reference->id }}</td>
                            <td>{{ $reference->Class }}</td>
                            <td>{{ $reference->Module }}</td>
                            <td>{{ $reference->Description }}</td>
                            <td>{{ $reference->created_at }}</td>
                            <td>
                                <a href="{{ route('admin.reference.edit', encrypt($reference->id)) }}"
                                    class="btn btn-sm btn-primary">Edit</a>
                            </td>
                            <td>
                                <form action="{{ route('admin.reference.destroy', encrypt($reference->id)) }}" method="POST"
                                    onsubmit="return confirm('Are sure want to delete?')">
                                    @method('DELETE')
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @section('js')
        <script>
            $(function() {
                $('#referenceTable').DataTable({
                    "paging": true,
                    "searching": true,
                    "ordering": true,
                    "responsive": true,
                });
            });
        </script>
    @endsection
</x-admin>
