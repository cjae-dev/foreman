@csrf
@if(isset($project)) @method('PATCH') @endif
<div class="field"><label class="label" for="name">Project name</label><input class="input" id="name" name="name" value="{{ old('name', $project->name ?? '') }}" required>@error('name')<div class="error">{{ $message }}</div>@enderror</div>
<div class="field"><label class="label" for="description">Description</label><textarea class="textarea" id="description" name="description">{{ old('description', $project->description ?? '') }}</textarea>@error('description')<div class="error">{{ $message }}</div>@enderror</div>
<div class="field"><label class="label" for="status">Status</label><select class="select" id="status" name="status"><option value="active" @selected(old('status', $project->status ?? 'active') === 'active')>Active</option><option value="archived" @selected(old('status', $project->status ?? '') === 'archived')>Archived</option></select></div>
<div class="field">
    <label class="label">Project access</label>
    <div class="checkbox-grid">
        @foreach($members as $member)
            @php($selected = collect(old('members', isset($project) ? $project->members->pluck('id')->all() : [auth()->id()]))->contains($member->id))
            <label class="check-item"><input type="checkbox" name="members[]" value="{{ $member->id }}" @checked($selected)><span><strong>{{ $member->name }}</strong><br><span class="small muted">{{ $member->email }}</span></span></label>
        @endforeach
    </div>
    @error('members.*')<div class="error">{{ $message }}</div>@enderror
</div>
<div class="actions"><button class="btn btn-primary" type="submit">{{ isset($project) ? 'Save changes' : 'Create project' }}</button><a class="btn btn-secondary" href="{{ isset($project) ? route('projects.show', $project) : route('projects.index') }}">Cancel</a></div>
