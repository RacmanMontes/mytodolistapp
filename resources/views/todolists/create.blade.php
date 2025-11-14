<x-layout2>
     <div class="grid-bg"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div id="particles-js"></div>
   <div class="task-container">
    <h2 class="page-title">Create New Task</h2>

    <form method="POST" action="{{ route('todolist.store') }}" class="task-form">
      @csrf
      @method('POST')

      <div class="form-group">
        <label for="title">Task</label>
        <input type="text" id="title" name="title" placeholder="Enter task title" required>
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" placeholder="Enter task description"></textarea>
      </div>

     

      <div class="form-actions">
        <button type="submit" class="btx btn_add">Add</button>
        <a href="{{ route('todolist.index') }}" class="btx btn_cancel">Cancel</a>
      </div>
    </form>
  </div>
</x-layout2>
