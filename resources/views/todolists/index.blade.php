<x-layout2>
    <div class="grid-bg"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div id="particles-js"></div>
<div class="container">
    <div class="filter-section">
        
        <h2>To-Do List</h2>

        
        <div class="right-actions">
           <form method="GET" action="{{ route('todolist.index') }}" class="filter-form">
                <select style="background-color:black;"  name="status" onchange="this.form.submit()">
                    <option value="" {{ request('status') === null || request('status') === '' ? 'selected' : '' }}>All</option>
                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Done</option>
                    <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Ongoing</option>
                </select>
            </form>

            <a href="{{ route('todolist.create') }}" class="create-btn">Add new task</a>
        </div>
    </div>

    <table class="todo-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Task</th>
                <th>Description</th>
                <th>Status</th>
                <th>Date_Created</th>
                <th>Date_Completed</th>
                <th>Action</th>
            </tr>
        </thead>
       <tbody>
        @if($todos->isEmpty())
            <tr>
                <td colspan="7" style="text-align:center; padding:20px; font-style:italic; color:#777;">
                    No task yet.
                </td>
            </tr>
        @else

        @foreach($todos as $todo)
        <tr>
            <td>{{ $todo->id }}</td>
            <td>{{ $todo->title }}</td>
            <td>{{ $todo->description }}</td>
            <td class="{{ $todo->is_done ? 'done' : 'ongoing' }}">{{ $todo->is_done ? 'Done' : 'Ongoing' }}</td>
            <td>{{ $todo->created_at ? $todo->created_at->format('Y-m-d h:i A') : '---' }}</td>
            <td>{{ $todo->completed_at ? $todo->completed_at->format('Y-m-d h:i A') : '---' }}</td>
            <td class="actions">
               @if($todo->is_done)
    <a class="edit-btn disabled" style="pointer-events: none; opacity: 0.5; cursor: not-allowed;">Edit</a>
@else
    <a href="{{ route('todolist.edit', $todo->id) }}" class="edit-btn">Edit</a>
@endif

                <form method="POST" action="{{ route('todolist.destroy', $todo->id) }}" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="delete-btn" onclick="return confirm('Are you sure?');">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    @endif
</tbody>

    </table>
</div>

</x-layout2>
