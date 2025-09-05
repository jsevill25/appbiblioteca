@extends('layouts.admin')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h3>Gestión de Usuarios</h3>
        <button id="btn-new" class="btn btn-primary">Nuevo Usuario</button>
    </div>

    <div id="users-table">
        @include('admin.users.partials.table', ['users' => $users])
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modal-create-user" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Nuevo Usuario</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body" id="modal-create-body">
        <form id="user-create-form">
            @csrf
            <div class="mb-2"><label>Nombre</label><input name="name" class="form-control" required></div>
            <div class="mb-2"><label>Email</label><input name="email" type="email" class="form-control" required></div>
            <div class="mb-2"><label>Contraseña</label><input name="password" type="password" class="form-control" required></div>
            <div class="mb-2"><label>Rol</label><select name="role" class="form-control"><option value="user">User</option><option value="admin">Admin</option></select></div>
            <div class="text-end"><button class="btn btn-primary">Crear</button></div>
        </form>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
$(function(){
    $('#btn-new').on('click', function(){ $('#modal-create-user').modal('show'); });

    $('#user-create-form').on('submit', function(e){
        e.preventDefault();
        const data = $(this).serialize();
        $.post("{{ route('admin.users.store') }}", data, function(res){
            toastr.success('Usuario creado');
            $('#modal-create-user').modal('hide');
            // reload table
            $.get("{{ route('admin.users.index') }}", function(html){ $('#users-table').html($(html).find('#users-table').html()); });
        }).fail(function(xhr){ toastr.error(xhr.responseJSON?.message || 'Error'); });
    });

    $(document).on('click', '.btn-toggle-role', function(){
        const id = $(this).data('id');
        $.post('/admin/users/' + id + '/toggle-role', {_token: $('meta[name=csrf-token]').attr('content')}, function(res){
            toastr.info('Rol actualizado a ' + res.role);
            $.get("{{ route('admin.users.index') }}", function(html){ $('#users-table').html($(html).find('#users-table').html()); });
        });
    });

    $(document).on('click', '.btn-delete-user', function(){
        if(!confirm('Eliminar usuario?')) return;
        const id = $(this).data('id');
        $.ajax({ url: '/admin/users/' + id, method: 'DELETE', headers: { 'X-CSRF-TOKEN': $('meta[name=csrf-token]').attr('content') }, success: function(){ toastr.success('Usuario eliminado'); $.get("{{ route('admin.users.index') }}", function(html){ $('#users-table').html($(html).find('#users-table').html()); }); }});
    });
});
</script>
@endpush
@endsection