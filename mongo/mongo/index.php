<?php
require 'vendor/autoload.php';

$collection = (new MongoDB\Client)->testdb->users;

// Check if AJAX
$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';


if ($isAjax || $_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Content-Type: application/json');

    // if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    //     echo json_encode(iterator_to_array($collection->find([], ['sort' => ['_id' => -1]])));
    //     exit;
    // }

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $limit = 10;
        $skip = ($page - 1) * $limit;

        $cursor = $collection->find([], ['limit' => $limit, 'skip' => $skip, 'sort' => ['_id' => -1]]);
        $total = $collection->countDocuments();

        echo json_encode([
            'users' => iterator_to_array($cursor),
            'total' => $total,
            'page' => $page,
            'pages' => ceil($total / $limit)
        ]);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = json_decode(file_get_contents("php://input"), true);
        $collection->insertOne($data);
        echo json_encode(['status' => 'User added']);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
        $data = json_decode(file_get_contents("php://input"), true);
        $id = $data['_id'];
        unset($data['_id']);
        $collection->updateOne(['_id' => new MongoDB\BSON\ObjectId($id)], ['$set' => $data]);
        echo json_encode(['status' => 'User updated']);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
        $id = $_GET['id'];
        $collection->deleteOne(['name' => $id]);
        echo json_encode(['status' => 'User deleted']);
        exit;
    }
}
?>

<!-- Below is the HTML, VueJS & Bootstrap code -->
<!DOCTYPE html>
<html>
<head>
    <title>MongoDB CRUD - Single Page</title>
    <script src="https://cdn.jsdelivr.net/npm/vue@2/dist/vue.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet" >
</head>
<body>
<div id="app" class="container mt-5">
    <h2 class="mb-4">Users Manager</h2>

    <form @submit.prevent="submitForm">
        <div class="form-row">
            <div class="form-group col-md-3"><input v-model="form.name" class="form-control" placeholder="Name"></div>
            <div class="form-group col-md-3"><input v-model="form.email" class="form-control" placeholder="Email"></div>
            <div class="form-group col-md-2"><input v-model="form.mobile" class="form-control" placeholder="Mobile"></div>
            <div class="form-group col-md-2">
                <select v-model="form.gender" class="form-control">
                    <option disabled value="">Gender</option>
                    <option>Male</option><option>Female</option><option>Other</option>
                </select>
            </div>
            <div class="form-group col-md-4"><input v-model="form.address" class="form-control" placeholder="Address"></div>
            <div class="form-group col-md-4"><input v-model="form.college" class="form-control" placeholder="College"></div>
            <div class="form-group col-md-4"><input v-model="form.department" class="form-control" placeholder="Department"></div>
        </div>
        <button class="btn btn-primary">{{ form._id ? 'Update' : 'Add' }} User</button>
        <button class="btn btn-secondary ml-2" @click="resetForm">Reset</button>
    </form>

    <hr>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Name</th><th>Email</th><th>Mobile</th><th>Gender</th><th>Address</th><th>College</th><th>Department</th><th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <tr v-for="user in users" :key="user._id.$oid">
            <td>{{ user.name }}</td>
            <td>{{ user.email }}</td>
            <td>{{ user.mobile }}</td>
            <td>{{ user.gender }}</td>
            <td>{{ user.address }}</td>
            <td>{{ user.college }}</td>
            <td>{{ user.department }}</td>
            <td>
                <button class="btn btn-sm btn-warning" @click="editUser(user)">Edit</button>
                <button class="btn btn-sm btn-danger" @click="deleteUser(user._id.$oid)">Delete</button>
            </td>
        </tr>
        </tbody>
    </table>
    <!-- <nav v-if="totalPages > 1">
        <ul class="pagination">
            <li class="page-item" :class="{ disabled: page === 1 }">
                <a class="page-link" href="#" @click.prevent="prevPage">Previous</a>
            </li>

            <li class="page-item"
                v-for="n in totalPages"
                :key="n"
                :class="{ active: page === n }">
                <a class="page-link" href="#" @click.prevent="goToPage(n)">{{ n }}</a>
            </li>

            <li class="page-item" :class="{ disabled: page === totalPages }">
                <a class="page-link" href="#" @click.prevent="nextPage">Next</a>
            </li>
        </ul>
    </nav> -->
    <nav v-if="totalPages > 1">
        <ul class="pagination justify-content-center">
            <li class="page-item" :class="{ disabled: page === 1 }">
                <a class="page-link" href="#" @click.prevent="prevPage">Previous</a>
            </li>

            <li class="page-item"
                v-for="p in getPages()"
                :key="p"
                :class="{ active: p === page, disabled: p === '...' }">
                <a class="page-link" href="#" v-if="p !== '...'" @click.prevent="goToPage(p)">{{ p }}</a>
                <span class="page-link" v-else>…</span>
            </li>

            <li class="page-item" :class="{ disabled: page === totalPages }">
                <a class="page-link" href="#" @click.prevent="nextPage">Next</a>
            </li>
        </ul>
    </nav>
</div>

<script>
    new Vue({
        el: '#app',
        data: {
            users: [],
            form: {
                name: '',
                email: '',
                mobile: '',
                gender: '',
                address: '',
                college: '',
                department: ''
            },
            page: 1,
            totalPages: 0
        },
        mounted() {
            this.loadUsers();
        },
        methods: {
            // loadUsers() {
            //     axios.get('index.php', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            //     .then(res => {
            //         console.log('Fetched data:', res.data); 
            //         this.users = res.data;
            //     })
            //     .catch(err => console.error(err));
            // },
            loadUsers(page = 1) {
                this.page = page;
                axios.get(`index.php?page=${page}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(res => {
                        this.users = res.data.users;
                        this.totalPages = res.data.pages;
                    })
                    .catch(err => console.error(err));
            },
            nextPage() {
                if (this.page < this.totalPages) this.loadUsers(this.page + 1);
            },
            prevPage() {
                if (this.page > 1) this.loadUsers(this.page - 1);
            },
            goToPage(p) {
                this.loadUsers(p);
            },
            getPages() {
                const pages = [];
                const maxVisible = 5; // number of visible page buttons around current

                const start = Math.max(2, this.page - Math.floor(maxVisible / 2));
                const end = Math.min(this.totalPages - 1, this.page + Math.floor(maxVisible / 2));

                pages.push(1); // always show first

                if (start > 2) pages.push('...');

                for (let i = start; i <= end; i++) {
                    pages.push(i);
                }

                if (end < this.totalPages - 1) pages.push('...');

                if (this.totalPages > 1) pages.push(this.totalPages); // always show last

                return pages;
            },
            submitForm() {
                if (this.form._id) {
                    // Update user
                    axios.put('index.php', this.form)
                        .then(() => {
                            this.resetForm();
                            this.loadUsers();
                        });
                } else {
                    // Add user
                    axios.post('index.php', this.form)
                        .then(() => {
                            this.resetForm();
                            this.loadUsers();
                        });
                }
            },
            editUser(user) {
                this.form = { ...user };
            },
            deleteUser(id) {
                if (confirm('Are you sure to delete?')) {
                    axios.delete(`index.php?id=${id}`)
                        .then(() => this.loadUsers());
                }
            },
            resetForm() {
                this.form = {
                    name: '', email: '', mobile: '', gender: '',
                    address: '', college: '', department: ''
                };
            }
        }
    });
</script>
</body>
</html>