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
                                Tentmakers Institute
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                    <tr>
                                        <th>Contact Address</th>
                                        <th>Postal Address</th>
                                        <th>Next of Kin</th>
                                        <th>Next of Kin Address</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tfoot>
                                    <tr>
                                        <th>Contact Address</th>
                                        <th>Postal Address</th>
                                        <th>Next of Kin</th>
                                        <th>Next of Kin Address</th>
                                        <th>Action</th>
                                    </tr>
                                    </tfoot>
                                    <tbody>
                                        @foreach($tentmaker as $tentmakers)
                                        <tr>
                                            <td>{{$tentmakers->contact_address}}</td>
                                            <td>{{$tentmakers->postal_address}}</td>
                                            <td>{{$tentmakers->next_of_kin}}</td>
                                            <td>{{$tentmakers->next_of_kin_address}}</td>
                                            <td><button type="submit" class="btn btn=link btn-sm">Update</button></td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </main>

@include('admin/partials/footer')')