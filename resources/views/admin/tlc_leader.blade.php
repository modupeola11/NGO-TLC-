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
                                TLC leaders Section
                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">
                                Add New TLC leader
                                </button>

                                @if(session()->has('message'))
                                    <div class="alert alert-success">
                                        {{ session()->get('message') }}
                                    </div>
                                @endif

                                @if(session()->has('message101'))
                                    <div class="alert alert-success">
                                        {{ session()->get('message101') }}
                                    </div>
                                @endif
                            </div>

<!-- The Modal -->
<div class="modal fade" id="myModal">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <div class="alert alert-info"><h4 style="font-size: 14px" class="text-info">Fill in the infomation below</h4></div>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
      <div class="card-body mx-auto">
            <form action="/tlc_leader" method="post">
                @csrf
                <label for="">Center</label>
                <input type="text" name="center"  class="form-control">

                <label for="">Coordinator Name</label>
                <input type="text" name="coordinator_name"  class="form-control">

                <label for="">Phone Number1</label>
                <input type="text" name="phone_no" class="form-control">

                <label for="">Phone Number2</label>
                <input type="text" name="phone_no2" class="form-control">

                <label for="">Country</label>
                <input type="text" name="country" class="form-control">
                
                <center>
                <button type="submit" class="btn btn-primary btn-sm" style="border-radius: 0px; font-size: 10px">
                    Add Record
                </button>
                </center>
            </form>
    </div>
      </div>

      <!-- Modal footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>


        <div class="card-body">
            <table id="datatablesSimple" style="font-size: 14px">
                <thead>
                    <tr>
                        <th>id</th>
                        <th>Center</th>
                        <th>coordinator Name</th>
                        <th>Phone number 1</th>
                        <th>Phone number 2</th>
                        <th>Country</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>id</th>
                        <th>Center</th>
                        <th>coordinator Name</th>
                        <th>Phone number 1</th>
                        <th>Phone number 2</th>
                        <th>Country</th>
                        <th>Action</th>
                    </tr>
                </tfoot>
                <tbody>
                @foreach($leader as $leaders)
                    <tr>
                        <td>{{$leaders->id}}</td>
                        <td>{{$leaders->center}}</td>
                        <td>{{$leaders->coordinator_name}}</td>
                        <td>{{$leaders->phone_no}}</td>
                        <td>{{$leaders->phone_no2}}</td>
                        <td>{{$leaders->country}}</td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group" aria-label="...">
                                <a href="{{url('/edit_leader', $leaders->id)}}" class="btn btn-primary btn-sm" style="font-size: 8px; border: 0px">Edit</a>
                            <a href="{{url('/delete_leader', $leaders->id)}}" class="btn btn-danger btn-sm" style="font-size: 8px; border: 0px" onclick="delete_check(event)">Delete</a>
                            </div>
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

<script>
    
    function delete_check(event){
        var x= confirm("Are you sure you want to delete?");
        if(x==true){
            return true;
        }
        else if(x==false){
            event.preventDefault();
        }
    }
</script>