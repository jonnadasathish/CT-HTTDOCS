<?php 
require 'config.php';

print_r($_SESSION);
if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'] =='Y'){
}else{
    header('location: /axios2/');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Vue Employee CRUD</title>
    <script src="https://cdn.jsdelivr.net/npm/vue@3.4.15/dist/vue.global.prod.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div id="app" class="container mt-4">
    <div class="d-flex justify-content-between mb-3">
        <h2>Employee Details</h2>
        <button class="btn btn-primary" @click="openAddModal">Add Employee</button>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>User ID</th><th>Name</th><th>Email</th><th>Mobile</th><th>Address</th>
                <th>Status</th><th>Created</th><th>Modified</th><th>Edit</th><th>Delete</th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="user in users" :key="user.id">
                <td>{{ user.id }}</td>
                <td>{{ user.name }}</td>
                <td>{{ user.email }}</td>
                <td>{{ user.mobile }}</td>
                <td>{{ user.address }}</td>
                <td>{{ user.status == 1 ? 'Yes' : 'No' }}</td>
                <td>{{ user.created_date }}</td>
                <td>{{ user.modified_date }}</td>
                <td><button class="btn btn-sm btn-warning" @click="openEditModal(user)">Edit</button></td>
                <td><button class="btn btn-sm btn-danger" @click="deleteUser(user.id)">Delete</button></td>
            </tr>
        </tbody>
    </table>

    <div class="modal" tabindex="-1" :class="{show: showModal}" style="display:block" v-if="showModal">
        <div class="modal-dialog">
            <form @submit.prevent="saveUser" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ isEdit ? 'Edit Employee' : 'Add Employee' }}</h5>
                    <button type="button" class="btn-close" @click="showModal = false"></button>
                </div>
                <div class="modal-body">
                    <input v-model="form.name" class="form-control mb-2" placeholder="Name" required>
                    <input v-model="form.email" class="form-control mb-2" placeholder="Email" type="email" required>
                    <input v-model="form.mobile" class="form-control mb-2" placeholder="Mobile" required>
                    <input v-model="form.address" class="form-control mb-2" placeholder="Address"  required>

                    <input v-if="!isEdit" v-model="form.password" class="form-control mb-2" placeholder="Password" type="password" required>

                    <div class="mb-2">
                        <label>Status:</label><br>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" id="statusYes" value="1" v-model="form.status">
                            <label class="form-check-label" for="statusYes">Yes</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" id="statusNo" value="0" v-model="form.status">
                            <label class="form-check-label" for="statusNo">No</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" @click="showModal = false">Close</button>
                    <button class="btn btn-primary">{{ isEdit ? 'Update' : 'Save' }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const { createApp } = Vue;

createApp({
    data() {
        return {
            users: [],
            showModal: false,
            isEdit: false,
            form: {
                id: '',
                name: '',
                email: '',
                mobile: '',
                address: '',
                password: '',
                status: '1'
            }
        };
    },
    mounted() {
        this.fetchUsers();
    },
    methods: {
        fetchUsers() {
            axios.get('crud.php', { params: { action: 'list' } })
                .then(res => this.users = res.data.users);
        },
        openAddModal() {
            this.resetForm();
            this.isEdit = false;
            this.showModal = true;
        },
        openEditModal(user) {
            this.form = { ...user };
            this.isEdit = true;
            this.showModal = true;
        },
        saveUser() {
            const formData = new FormData();
            for (let key in this.form) {
                if (this.isEdit && key === 'password') continue;
                formData.append(key, this.form[key]);
            }
            formData.append('action', this.isEdit ? 'update' : 'add');

            axios.post('crud.php',formData).then(res => {
                if (res.data.success) {
                    alert(this.isEdit ? "User updated" : "User added");
                    this.showModal = false;
                    this.fetchUsers();
                } else {
                    alert("Failed to save user");
                }
            });
        },
        deleteUser(id) {
            if (confirm("Are you sure to delete this user?")) {
                axios.post('crud.php', new URLSearchParams({ action: 'delete', id }))
                    .then(res => {
                        if (res.data.success) {
                            alert("User deleted");
                            this.fetchUsers();
                        } else {
                            alert("Failed to delete user");
                        }
                    });
            }
        },
        resetForm() {
            this.form = {
                id: '',
                name: '',
                email: '',
                mobile: '',
                address: '',
                password: '',
                status: '1'
            };
        }
    }
}).mount('#app');
</script>
</body>
