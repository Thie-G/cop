
<form action="{{ route('admin.users.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Roles</label>
        @foreach($roles as $role)
            <div class="form-check">
                <input type="checkbox" name="roles[]" value="{{ $role->name }}" 
                    {{ $user->hasRole($role->name) ? 'checked' : '' }}>
                <label>{{ $role->name }}</label>
            </div>
        @endforeach
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
</form>

