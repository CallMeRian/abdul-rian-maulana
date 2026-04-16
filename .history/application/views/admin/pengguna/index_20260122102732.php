 <?php $this->load->view('admin/layout/header'); ?>
 <?php $this->load->view('admin/layout/sidebar'); ?>
 <div class="container">
   <?php $this->load->view('admin/layout/topbar'); ?>

   <h2><i class="fas fa-users"></i> Data Pengguna</h2>

   <button class="btn-add">
     <i class="fas fa-user-plus"></i> Tambah Pengguna
   </button>

   <table>
     <thead>
       <tr>
         <th>No</th>
         <th>Nama</th>
         <th>Username</th>
         <th>Role</th>
         <th>Aksi</th>
       </tr>
     </thead>
     <tbody>
       <tr>
         <td>1</td>
         <td>Andi Saputra</td>
         <td>andi</td>
         <td>Admin</td>
         <td>
           <button class="btn-edit"><i class="fas fa-edit"></i></button>
           <button class="btn-delete"><i class="fas fa-trash"></i></button>
         </td>
       </tr>
       <tr>
         <td>2</td>
         <td>Budi Santoso</td>
         <td>budi</td>
         <td>Petugas</td>
         <td>
           <button class="btn-edit"><i class="fas fa-edit"></i></button>
           <button class="btn-delete"><i class="fas fa-trash"></i></button>
         </td>
       </tr>
     </tbody>
   </table>
 </div>
