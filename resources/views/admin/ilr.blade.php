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
                                TLC International Leadership Retreat
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                    <tr>
                                        <th>Contact Address</th>
                                        <th>Church Affilation and Address</th>
                                        <th>Born Again</th>
                                        <th>When Born Again</th>
                                        <th>Center</th>
                                        <th>Role</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tfoot>
                                    <tr>
                                        <th>Contact Address</th>
                                        <th>Church Affilation and Address</th>
                                        <th>Born Again</th>
                                        <th>When Born Again</th>
                                        <th>Center</th>
                                        <th>Role</th>
                                        <th>Action</th>
                                    </tr>
                                    </tfoot>
                                    <tbody>
                                        @foreach($ilr as $ilrs)
                                        <tr>
                                            <td>{{$ilrs->contact_address}}</td>
                                            <td>{{$ilrs->church_affilation_and_address}}</td>
                                            <td>{{$ilrs->born_again}}</td>
                                            <td>{{$ilrs->center}}</td>
                                            <td>{{$ilrs->role}}</td>
                                            <td><button type="submit" class="btn btn=link btn-sm">Update</button></td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </main>

@include('admin/partials/footer')