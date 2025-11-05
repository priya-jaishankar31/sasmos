@extends('admink.template')
@section('main')
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>


  {{--  <script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>--}}
  <script type="text/javascript" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>

  <link href="https://cdn.datatables.net/v/dt/dt-1.13.4/datatables.min.css" rel="stylesheet"/>
  <link  href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">


  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

  <style>
    input {
      padding: 8px;
      width: 250px;
      border: 1px solid #ccc;
      border-radius: 4px;
      text-align: center;
    }

    .ms-dropdown {
      position: relative;
      width: 250px;
      font-family: Arial, sans-serif;
    }

    .dropdown-btn {
      padding: 10px;
      background: #f0f0f0;
      border: 1px solid #ccc;
      cursor: pointer;
      text-align: center;
      border-radius: 5px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .dropdown-content {
      display: none;
      position: absolute;
      width: 100%;
      background: white;
      border: 1px solid #ccc;
      box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
      z-index: 1000;
      border-radius: 5px;
      padding: 10px;
    }

    .dropdown-content input[type="text"] {
      width: 100% !important;
      padding: 5px;
      margin-bottom: 5px;
      border: 1px solid #ccc;
      border-radius: 3px;
    }

    .ms-dropdown.open .dropdown-content {
      display: block;
    }

    .dropdown-content label {
      display: block;
      padding: 5px;
      cursor: pointer;
    }

    .dropdown-content label:hover {
      background-color: #f0f0f0;
    }

    .dropdown-content input {
      width: unset !important;
    }

    table {
      border: 1px solid #dfdfdf;
    }

    thead th {
      font-size: 16px;
      color: #000000 !important;
      font-weight: 900;
    }

    .filtersection {
      border: 3px solid green; /* Green border */
      border-radius: 10px; /* Rounded corners */
      background-color: lightyellow; /* Background colour */
      padding: 15px;
      width: 250px;
    }
  </style>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">


    <!-- Main content -->
    <section class="content">



      <div class="row">
        <div class="col-md-12">

          <!-- LINE CHART -->
          <div class="box box-info">
            <div class="box-header with-border">
              <div class="row">
                <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
                  <h3 class="box-title">Vendor Users </h3>
                  <h5 style="margin-top: -18px;margin-left:150px;"></h5>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">

                </div>

              </div>
            </div>
            <div style="height:10px;"></div>
            <div class="row">
              <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
            <div class="box-body">
              <div style="overflow-x: auto;">
                <table id="dtBasicExample" class="table table-striped table-bordered" cellspacing="0" width="100%">
                  <thead>
                  <tr>
                    <th style="width: 2%;">Slno</th>
                    <th style="width: 20%;" >Vendor&nbsp;Code</th>
                    <th style="width: 20%;">User&nbsp;Name</th>
                    <th style="width: 20%;">Email</th>
                    <th style="width: 5%;">Password</th>
                    <th  width="2%">Status</th>
                    <th  width="2%">Action</th>

                  </tr>
                  </thead>
                  <tbody>
                  @foreach ($recordlist as $list)
                    <tr>
                      <td>{{$i++}}</td>


                      <td>{{$list->vendor_id}}</td>
                      <td>{{$list->username}}</td>
                      <td>{{$list->email}}</td>
                      <td>{{$list->hashval}}</td>
                      <td>{{$list->status}}</td>
                      <td><a href="editvendorusers?id={{$list->id}}"> <i class="fa fa-edit" style="color: blue;"></i></a>&nbsp;&nbsp;<i class="fa fa-trash" style="color: red;" id="{{$list->id}}" onclick="removevendorusers(this.id);" ></i></td>

                    </tr>
                  @endforeach
                  </tbody>

                </table>
              </div>


            </div>

              </div>
              <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                <div class="box-body">
                  <div style="overflow-x: auto;">

                    @if($editid!="0")

                      <div class="container mt-5">

                        <h4>Edit Vendor Users</h4>
                        <form id="selectdate" name="selectdate" action="vendorusersedit" method="post" enctype="multipart/form-data"  >
                          {{ csrf_field() }}
                          <div class="mb-3">
                            <input type="hidden" name="editid" value="{{$editid}}"/>
                            <label for="name" class="form-label">Vendor Code</label>
                            <input type="text" style="width: 250px;" class="form-control" name="vendorcode" value="{{ $vendorcode }}"  placeholder="Vendor Code..." >

                            <span ><font color="red">{{ $errors->first('vendorcode') }}</font></span>

                          </div>

                          <div class="mb-3">
                            <label for="email" class="form-label">User Name</label>
                            <input type="text" style="width: 250px;" class="form-control" name="username" value="{{ $username }}"  placeholder="User Name..." >

                            <span ><font color="red">{{ $errors->first('username') }}</font></span>
                          </div>
                          <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" style="width: 250px;" class="form-control" name="email" value="{{$email }}"  placeholder="Email..." >

                            <span ><font color="red">{{ $errors->first('email') }}</font></span>
                          </div>

                          <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="text" style="width: 250px;" class="form-control" name="pw" value="{{ $pw }}"  placeholder="Password..." >

                            <span ><font color="red">{{ $errors->first('pw') }}</font></span>
                          </div>
                          <div class="mb-3">
                            <label for="password" class="form-label">Status</label>
                            <select class="form-control" style="width: 250px;" name="status"    aria-label="Default select example">

                              <option value="Active" @if($status=='Active') selected @endif>Active</option>
                              <option value="Inactive" @if($status=='Inactive') selected @endif>Inactive</option>

                            </select>

                          </div>

                          <div class="mb-3" style="height: 15px;">

                          </div>

                          <button type="submit" class="btn btn-primary">Update</button>
                          <div class="mb-3" style="height: 15px;">

                          </div>
                        </form>
                      </div>

                    @else

                    <div class="container mt-5">

                      <h4>New Vendor Users</h4>
                      <form id="selectdate" name="selectdate" action="postvendorusers" method="post" enctype="multipart/form-data"  >
                        {{ csrf_field() }}
                        <div class="mb-3">
                          <label for="name" class="form-label">Vendor Code</label>
                          <input type="text" style="width: 250px;" class="form-control" name="vendorcode" value="{{ old('vendorcode') }}"  placeholder="Vendor Code..." >

                          <span ><font color="red">{{ $errors->first('vendorcode') }}</font></span>

                        </div>

                        <div class="mb-3">
                          <label for="email" class="form-label">User Name</label>
                          <input type="text" style="width: 250px;" class="form-control" name="username" value="{{ old('username') }}"  placeholder="User Name..." >

                          <span ><font color="red">{{ $errors->first('username') }}</font></span>
                        </div>
                        <div class="mb-3">
                          <label for="email" class="form-label">Email</label>
                          <input type="email" style="width: 250px;" class="form-control" name="email" value="{{ old('email') }}"  placeholder="Email..." >

                          <span ><font color="red">{{ $errors->first('email') }}</font></span>
                        </div>

                        <div class="mb-3">
                          <label for="password" class="form-label">Password</label>
                          <input type="text" style="width: 250px;" class="form-control" name="pw" value="{{ old('pw') }}"  placeholder="Password..." >

                          <span ><font color="red">{{ $errors->first('pw') }}</font></span>
                        </div>
                        <div class="mb-3">
                          <label for="password" class="form-label">Status</label>
                          <select class="form-control" style="width: 250px;" name="status"    aria-label="Default select example">

                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>

                          </select>

                        </div>

                        <div class="mb-3" style="height: 15px;">

                        </div>

                        <button type="submit" class="btn btn-primary">Submit</button>
                        <div class="mb-3" style="height: 15px;">

                        </div>
                      </form>
                    </div>

                    @endif

                    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
                  </div>


                </div>

              </div>
              <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">


              </div>
            </div>

            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
      </div>

      <!-- /.content -->
      <div class="modal fade" tabindex="-1" id="confirmModal"
           data-keyboard="false" data-backdrop="static">
        <div class="modal-dialog modal-lg" style="width:300px;">
          <div class="modal-content">
            <div class="modal-header">

              <h6 class="modal-title">Confirmation For Remove</h6>
              <button type="button" class="close" data-bs-dismiss="modal">
                ×
              </button>
            </div>
            <div class="modal-body">
              <div class="form-group-inner input-with-success">
                <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm12 col-xs-12">
                    <label class="login2 pull-left pull-left-pro">Are you sure to remove employee?</label>
                  </div>

                </div>
              </div>

              <div class="form-group-inner input-with-success" style="height: 10px;">

              </div>
              <div class="form-group-inner input-with-success">
                <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <label class="login2 pull-left pull-left-pro"></label>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="form-select-list">
                      <button type="button" class="btn btn-sm btn-warning login-submit-cs"   onclick="remove();">Yes</button>
                      <a href="{{url('/admin/customers')}}"> <input type="button" value="No" style="background-color:blue;" class="btn btn-sm btn-primary login-submit-cs"  /></a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

<input type="hidden" id="statusid" />

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <script>

    $(document).ready(function () {

      $('#dtBasicExample').DataTable();
      $('.dataTables_length').addClass('bs-select');
    });

    $('#dtBasicExample').DataTable({
      responsive: true // Enable automatic column adjustments
    });

  </script>
  <script>
    function removevendorusers(val)
    {

      if (confirm("Are you sure remove?")) {
        $.ajax({
          type: 'post',
          url: "{{url('/admin/removevendorusers')}}",
          data: {
            id: val,
            '_token': '{{csrf_token()}}'
          },
          success: function(data) {
            window.location.href="vendorusers";
          }
        });
      }
    }

  </script>



@stop
<!-- Date JS -->
