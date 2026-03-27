<base href='/public'>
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
                                Edit Leaders' Details here.

                                @if(session()->has('message'))
                                    <div class="alert alert-success">
                                        {{ session()->get('message') }}
                                    </div>
                                @endif

                            </div>
                            <div class="card-body col-md-6 mx-auto">
                                     @foreach($leader as $leaders)
                                    <form action="{{url('/update', $leaders->id)}}" method="post">
                                        @csrf
                                        @method('PUT')
                                        <label for="">Center</label>
                                        <input type="text" name="center" value={{$leaders->center}} class="form-control"><br>

                                        <label for="">Coordinator Name</label>
                                        <textarea name="coordinator_name" class="form-control" rows='1' cols='5' style="text-align: left">
                                        {{$leaders->coordinator_name}}
                                        </textarea>    
                                        <br>

                                        <label for="">Phone Number1</label>
                                        <input type="text" name="phone_no" class="form-control" value={{$leaders->phone_no}} ><br>

                                        <label for="">Phone Number2</label>
                                        <input type="text" name="phone_no2" class="form-control" value={{$leaders->phone_no2}} ><br>

                                        <label for="">Country</label>
                                        <input type="text" name="country" value={{$leaders->country}} class="form-control"><br>
                                        
                                        <center>
                                        <button type="submit" class="btn btn-primary btn-sm" style="border-radius: 0px; font-size: 10px">
                                            Update record
                                        </button>
                                        </center>
                                    </form>
                                    @endforeach
                            </div>
                        </div>
                    </div>
                </main>

@include('admin/partials/footer')