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
                                Retired But Not Tired
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                    <tr>
                                        <th>Contact Address</th>
                                        <th>Church Affilation and Address</th>
                                        <th>Eduational Qualification</th>
                                        <th>Job Retried</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tfoot>
                                    <tr>
                                        <th>Contact Address</th>
                                        <th>Church Affilation and Address</th>
                                        <th>Eduational Qualification</th>
                                        <th>Job Retried</th>
                                        <th>Action</th>
                                    </tr>
                                    </tfoot>
                                    <tbody>
                                        @foreach($retired as $retireds)
                                        <tr>
                                            <td>{{$retireds->contact_address}}</td>
                                            <td>{{$retireds->church_affilation_and_address}}</td>
                                            <td>{{$retireds->educational_qualification}}</td>
                                            <td>{{$retireds->job_reitired_from}}</td>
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