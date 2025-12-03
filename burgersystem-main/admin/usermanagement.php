<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>User Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.17.1/dist/cdn.min.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body style="background-color: aquamarine; font-family: Arial, sans-serif;">

<div class="container py-4" x-data="userManagement()">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="m-0" style="text-shadow: 1px 1px #fff;">User Management</h3>
    <a href="logout.php" class="btn btn-outline-secondary btn-sm">Logout</a>
  </div>

  <div class="row g-4">
    <!-- Create Admin Form -->
    <div class="col-12 col-lg-4">
      <div class="card" style="border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.2);">
        <div class="card-header">Create Admin</div>
        <div class="card-body">
          <form @submit.prevent="createAdmin">
            <div class="mb-3">
              <label class="form-label">Full name</label>
              <input type="text" class="form-control" x-model="newAdmin.fullname" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Username</label>
              <input type="text" class="form-control" x-model="newAdmin.username" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" class="form-control" x-model="newAdmin.password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Create Admin</button>
          </form>
        </div>
      </div>
    </div>

    <!-- Users Table -->
    <div class="col-12 col-lg-8">
      <div class="card" style="border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.2);">
        <div class="card-header d-flex justify-content-between align-items-center">
          <span>Users</span>
          <button @click="loadUsers" class="btn btn-sm btn-outline-primary">Refresh</button>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-striped table-hover m-0">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Full name</th>
                  <th>Username</th>
                  <th>Role</th>
                  <th>Status</th>
                  <th>Date Added</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <template x-for="user in users" :key="user.id">
                  <tr>
                    <td x-text="user.id"></td>
                    <td x-text="user.fullname"></td>
                    <td x-text="user.username"></td>
                    <td>
                      <span class="badge" :class="user.role === 'superadmin' ? 'bg-dark' : 'bg-secondary'" x-text="user.role"></span>
                    </td>
                    <td>
                      <span class="badge" :class="user.status === 'active' ? 'bg-success' : 'bg-danger'" x-text="user.status"></span>
                    </td>
                    <td x-text="user.date_added"></td>
                    <td>
                      <template x-if="user.role === 'admin'">
                        <button 
                          class="btn btn-sm" 
                          :class="user.status === 'active' ? 'btn-outline-danger' : 'btn-outline-success'" 
                          @click="toggleStatus(user)">
                          <span x-text="user.status === 'active' ? 'Suspend' : 'Activate'"></span>
                        </button>
                      </template>
                    </td>
                  </tr>
                </template>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
function userManagement() {
  return {
    users: [],
    newAdmin: { fullname: '', username: '', password: '' },

    async guard() {
      try {
        const fd = new FormData();
        fd.append('action', 'me');
        const res = await fetch('api/handler.php', { method: 'POST', body: fd }).then(r => r.json());
        if (!res || !res.success || !res.user || res.user.role !== 'superadmin') {
          window.location.href = 'cashier_dashboard.php';
        }
      } catch (e) {
        window.location.href = 'cashier_dashboard.php';
      }
    },

    async loadUsers() {
      const form = new FormData();
      form.append('action', 'list_users');
      const result = await fetch('api/handler.php', { method: 'POST', body: form }).then(r => r.json());
      if (!result.success) {
        await Swal.fire('Error', result.message || 'Failed to load users', 'error');
        return;
      }
      this.users = result.users || [];
    },

    async createAdmin() {
      const fd = new FormData();
      fd.append('action', 'create_admin');
      fd.append('fullname', this.newAdmin.fullname);
      fd.append('username', this.newAdmin.username);
      fd.append('password', this.newAdmin.password);
      const result = await fetch('api/handler.php', { method: 'POST', body: fd }).then(r => r.json());
      if (result.success) {
        await Swal.fire('Success', result.message || 'Admin created', 'success');
        this.newAdmin = { fullname: '', username: '', password: '' };
        this.loadUsers();
      } else {
        await Swal.fire('Error', result.message || 'Failed to create admin', 'error');
      }
    },

    async toggleStatus(user) {
      const nextStatus = user.status === 'active' ? 'suspended' : 'active';
      const fd = new FormData();
      fd.append('action', 'set_user_status');
      fd.append('user_id', user.id);
      fd.append('status', nextStatus);
      const result = await fetch('api/handler.php', { method: 'POST', body: fd }).then(r => r.json());
      if (result.success) {
        await Swal.fire('Success', result.message || 'User status updated', 'success');
        this.loadUsers();
      } else {
        await Swal.fire('Error', result.message || 'Failed to update status', 'error');
      }
    },

    init() {
      this.guard();
      this.loadUsers();
    }
  }
}
</script>

</body>
</html>
