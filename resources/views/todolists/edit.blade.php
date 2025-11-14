<x-layout2>
     <div class="grid-bg"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div id="particles-js"></div>
    <div class="task-container">
    <h2 class="page-title">Edit Task</h2>

    <form method="POST" action="{{ route('todolist.update', $todo->id) }}" class="task-form">
      @csrf
      @method('PUT')

      <div class="form-group">
        <label for="title">Task</label>
        <input type="text" id="title" name="title" placeholder="Enter task title"  value="{{ $todo->title }}" required>
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" placeholder="Enter task description">{{ $todo->description }}</textarea>
      </div>

      <div class="checkbox-group">
        <input type="checkbox" id="is_done" name="is_done" value="1">
        <label for="is_done">Mark as Done</label>
      </div>

      <div class="form-actions">
        <button type="submit" class="btx btn_add">Update</button>
        <a href="{{ route('todolist.index') }}" class="btx btn_cancel">Cancel</a>
      </div>
    </form>
  </div>
</x-layout2>
