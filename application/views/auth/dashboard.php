<div class="container mt-4">
  <div class="row">
    <div class="col-md-12">

      <h3>Dashboard</h3>
      <p>Welcome, <strong><?= htmlspecialchars($this->session->userdata('user_name')); ?></strong></p>

    
      <?php if($this->session->flashdata('error')): ?>
        <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
      <?php endif; ?>

      <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
      <?php endif; ?>

      <h5>Profile Photo</h5>
      <?php
        $user_photo = '';
        if (!empty($this->session->userdata('user_id'))) {
          $CI =& get_instance();
          $CI->load->model('User_model');
          $user = $CI->User_model->get_by_id($this->session->userdata('user_id'));
          if ($user && $user->profile_photo) {
            $user_photo = base_url('uploads/'.$user->profile_photo);
          }
        }
      ?>

      <?php if($user_photo): ?>
        <img src="<?= $user_photo; ?>" width="150" class="mb-3 rounded" alt="Profile Photo">
      <?php else: ?>
        <p>No profile photo uploaded yet.</p>
      <?php endif; ?>

      <form method="post" action="<?= site_url('dashboard/upload_photo'); ?>" enctype="multipart/form-data" class="mb-4">
        <div class="form-group">
          <input type="file" name="profile_photo" required class="form-control">
        </div>
        <button class="btn btn-secondary mt-2">Upload</button>
      </form>

      <hr>

      <h5>All Users</h5>
      <table id="usersTable" class="table table-striped table-bordered" style="width:100%">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Photo</th>
            <th>Joined</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </div>
</div>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function(){
  $('#usersTable').DataTable({
    ajax: {
      url: '<?= site_url('dashboard/users_list'); ?>',
      dataSrc: 'data'
    },
    columns: [
      { title: "ID" },
      { title: "Name" },
      { title: "Email" },
      { title: "Photo" },
      { title: "Joined" }
    ],
    responsive: true
  });
});
</script>
