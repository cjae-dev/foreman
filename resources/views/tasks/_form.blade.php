@csrf
@if(isset($task)) @method('PATCH') @endif
<div class="field"><label class="label" for="title">Task title</label><input class="input" id="title" name="title" value="{{ old('title', $task->title ?? '') }}" required>@error('title')<div class="error">{{ $message }}</div>@enderror</div>
<div class="field"><label class="label" for="description">Description</label><textarea class="textarea" id="description" name="description">{{ old('description', $task->description ?? '') }}</textarea>@error('description')<div class="error">{{ $message }}</div>@enderror</div>
<div class="grid-2">
    <div class="field"><label class="label" for="assignee_id">Assignee</label><select class="select" id="assignee_id" name="assignee_id"><option value="">Unassigned</option>@foreach($members as $member)<option value="{{ $member->id }}" @selected(old('assignee_id', $task->assignee_id ?? '') == $member->id)>{{ $member->name }}</option>@endforeach</select>@error('assignee_id')<div class="error">{{ $message }}</div>@enderror</div>
    <div class="field"><label class="label" for="due_date">Due date</label><input class="input" id="due_date" name="due_date" type="date" value="{{ old('due_date', isset($task) && $task->due_date ? $task->due_date->format('Y-m-d') : '') }}">@error('due_date')<div class="error">{{ $message }}</div>@enderror</div>
</div>
<div class="grid-2">
    <div class="field"><label class="label" for="status">Status</label><select class="select" id="status" name="status"><option value="todo" @selected(old('status', $task->status ?? 'todo') === 'todo')>To do</option><option value="in_progress" @selected(old('status', $task->status ?? '') === 'in_progress')>In progress</option><option value="done" @selected(old('status', $task->status ?? '') === 'done')>Done</option></select></div>
    <div class="field"><label class="label" for="priority">Priority</label><select class="select" id="priority" name="priority"><option value="low" @selected(old('priority', $task->priority ?? '') === 'low')>Low</option><option value="medium" @selected(old('priority', $task->priority ?? 'medium') === 'medium')>Medium</option><option value="high" @selected(old('priority', $task->priority ?? '') === 'high')>High</option></select></div>
</div>
<div class="actions"><button class="btn btn-primary" type="submit">{{ isset($task) ? 'Save task' : 'Create task' }}</button><a class="btn btn-secondary" href="{{ isset($task) ? route('projects.tasks.show',[$project,$task]) : route('projects.show',$project) }}">Cancel</a></div>
