@include('admin/partials/header')

<div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">TKP Dashboard</li>
                        </ol>

                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                Users
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>Previlege Escalation</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>Previlege Escalation</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        @foreach($user as $users)
                                        <tr>
                                            <td>{{$users->name}}</td>
                                            <td>{{$users->email}}</td>
                                            <td>{{$users->role}}</td>
                                            <td>
                                                <select name="" id="" style="border: none">
                                                    <option value="superadmin">Superadmin</option>
                                                    <option value="Admin">Admin</option>
                                                    <option value="Admin">User</option>
                                                </select>
                                                <a href="/update" class="btn btn-primary btn-sm" style="border-radius: 0px;">Update</a>
                                                <a href="/delete" class="btn btn-danger btn-sm" style="border-radius: 0px">Delete</a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </main>

@include('admin/partials/footer')