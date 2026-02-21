<template>
    <div class="container mt-4">
        <h2>CRUD Usuarios</h2>

        <button class="btn btn-primary mb-3" @click="openModal()">
            Nuevo
        </button>

        <hr>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Usuario</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                <tr v-for="user in users" :key="user.id">
                    <td>{{ user.id }}</td>
                    <td>{{ user.name }}</td>
                    <td>{{ user.username }}</td>
                    <td class="d-flex gap-2">
                        <button @click="edit(user)" class="btn btn-warning">Editar</button>
                        <button @click="deleteUser(user.id)" class="btn btn-danger">Eliminar</button>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Modal -->
        <div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="userModalLabel">{{ form.id ? 'Editar' : 'Nuevo' }}</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">

                        <div v-if="errors && Object.keys(errors).length > 0" class="alert alert-danger">
                            <ul class="mb-0">
                                <li v-for="(message, field) in errors" :key="field">
                                    {{ Array.isArray(message) ? message.join(', ') : message }}
                                </li>
                            </ul>
                        </div>

                        <input v-model="form.name" placeholder="Nombre" class="form-control mb-2">
                        <input v-model="form.username" placeholder="Usuario" class="form-control mb-2">
                        <input v-model="form.password" placeholder="Contraseña" class="form-control mb-2">
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" @click="save">Guardar</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<script>

import { Modal } from 'bootstrap'

const BASE_URL = 'http://localhost/crud-api/public/api/users'

export default {
    data() {
        return {
            users: [],
            modal: null,
            form: {
                id: null,
                name: '',
                username: '',
                password: ''
            },
            errors: {}
        }
    },

    mounted() {
        this.getUsers();
        this.modal = new Modal(document.getElementById('userModal'))
    },

    methods: {
        async getUsers() {
            const res = await fetch(BASE_URL);
            this.users = await res.json();
        },

        async save() {
            const url = this.form.id ? `${BASE_URL}/${this.form.id}` : BASE_URL;
            const method = this.form.id ? 'PUT' : 'POST';

            const response = await fetch(url, {
                method,
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(this.form)
            })

            const data = await response.json();

            if (data.errors) {
                this.errors = data.errors
                return
            }

            this.errors = {}
            this.modal.hide()
            this.getUsers()
        },

        edit(user) {
            this.form = { ...user }
            this.errors = {}
            this.modal.show()
        },

        async deleteUser(id) {
            await fetch(`${BASE_URL}/${id}`, {
                method: 'DELETE'
            });
            this.getUsers();
        },

        openModal() {
            this.form = { id: null, name: '', username: '', password: '' }
            this.modal.show()
        },

        closeModal() {
            this.modal.hide()
        }
    }
}

</script>