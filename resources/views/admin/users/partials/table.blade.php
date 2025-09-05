<table class="table table-striped">
    <thead><tr><th>ID</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Acciones</th></tr></thead>
    <tbody>
        @foreach($users as $user)
            <tr data-user-id="{{ $user->id }}">
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td><span class="user-role">{{ $user->role }}</span></td>
                <td>
                    <button class="btn btn-sm btn-secondary btn-toggle-role" data-id="{{ $user->id }}">Toggle Rol</button>
                    <button class="btn btn-sm btn-danger btn-delete-user" data-id="{{ $user->id }}">Eliminar</button>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

{{ $users->links() }}

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const baseUrl = "{{ url('admin/users') }}";
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    function handleError(res) {
        console.error('Request failed', res);
        alert('Ocurrió un error. Revisa la consola para más detalles.');
    }

    // Delegación: toggle role
    document.querySelectorAll('.btn-toggle-role').forEach(btn => {
        btn.addEventListener('click', async function (e) {
            e.preventDefault();
            const id = this.dataset.id;
            if (!id) return;

            this.disabled = true;
            const url = `${baseUrl}/${id}/toggle-role`;

            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({})
                });

                if (!res.ok) {
                    handleError(res);
                    return;
                }
                const data = await res.json();
                // esperar que el endpoint devuelva { role: 'newrole' } o similar
                const newRole = data.role ?? data.new_role ?? null;
                const row = this.closest('tr');
                if (newRole && row) {
                    const roleEl = row.querySelector('.user-role');
                    if (roleEl) roleEl.textContent = newRole;
                } else {
                    // Si no devuelve nuevo rol, recargar texto del servidor (opcional)
                    // simple fallback: toggle visual local (si tus roles son 'user'/'admin')
                    const rowRoleEl = this.closest('tr')?.querySelector('.user-role');
                    if (rowRoleEl) {
                        rowRoleEl.textContent = rowRoleEl.textContent === 'admin' ? 'user' : 'admin';
                    }
                }
                console.log('Rol actualizado', data);
            } catch (err) {
                console.error(err);
                alert('Error en la petición.');
            } finally {
                this.disabled = false;
            }
        });
    });

    // Delegación: delete user
    document.querySelectorAll('.btn-delete-user').forEach(btn => {
        btn.addEventListener('click', async function (e) {
            e.preventDefault();
            const id = this.dataset.id;
            if (!id) return;

            if (!confirm('¿Eliminar usuario? Esto es irreversible.')) return;

            this.disabled = true;
            const url = `${baseUrl}/${id}`;

            try {
                const res = await fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                });

                if (!res.ok) {
                    handleError(res);
                    return;
                }

                // Si la respuesta es 200/204 o JSON con éxito, eliminar fila
                const row = this.closest('tr');
                if (row) row.remove();

                console.log('Usuario eliminado:', id);
            } catch (err) {
                console.error(err);
                alert('Error al eliminar usuario.');
            } finally {
                this.disabled = false;
            }
        });
    });
});
</script>
@endpush
