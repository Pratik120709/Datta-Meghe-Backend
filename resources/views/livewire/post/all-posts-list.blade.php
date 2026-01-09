<div class="card">
    <div class="card-body">
        <h4>All Posts</h4>

        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Page</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th width="220">Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($list as $row)
                    <tr>
                        <td>{{ $row->id }}</td>
                        <td>{{ $row->page->page_title ?? '-' }}</td>
                        <td>{{ ucwords(str_replace('_',' ', $row->section_key)) }}</td>
                        <td>
                            <span class="badge bg-success">Active</span>
                        </td>
                        <td>
                            <a href="#"
                               class="btn btn-sm btn-warning">
                               Edit
                            </a>

                            <a href="#"
                               class="btn btn-sm btn-danger">
                               Delete
                            </a>

                            <a href="{{ route('super.posts.cards', [
                                    'page' => $row->page_id,
                                    'section' => $row->section_key
                               ]) }}"
                               class="btn btn-sm btn-primary">
                               All Cards
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No records found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
