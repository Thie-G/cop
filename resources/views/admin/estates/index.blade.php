<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Admin Estate') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                
                <div class="d-flex align-items-center justify-content-between">
                    <h3 class="mb-0">List Estates</h3>
                    <a href="{{route('estates.create')}}" class="btn btn-primary">Add Estate</a>
                </div>

                    <div>
                        @if(session()->has('success'))
                        <div>
                            <p style="color:green;">{{session('success')}}</p>
                        </div>
                        @endif
                    </div>

                    <table class="table table-striped">

                            <thead>
                                <tr>
                                <th scope="col">#</th>
                                <th scope="col">Name</th>
                                <th scope="col">Area</th>
                                <th scope="col">Location</th>
                                <th scope="col">Date</th>
                                <th scope="col">Admin</th>
                                <th scope="col">User</th>
                                </tr>
                            </thead>

                            <tbody>
                           
                            @foreach($estates as $estate)

                                <tr>
                                <th scope="row"></th>
                                <td>{{$estate->name}}</td>
                                <td>{{$estate->area}}</td>
                                <td>{{$estate->location}}</td>
                                <td>{{$estate->date_launched}}</td>
                                <td>{{$estate->adminemail}}</td>
                                <td>{{$estate->useremail}}</td>
                                <td>  <a href="{{route('estates.edit', ['estate' => $estate])}}" class="btn btn-sm btn-primary"><i class="fa-solid fa-edit"></i>edit</a></td>

                                    <td>
                                    <form action="{{route('estates.delete', ['estate'=>$estate])}}" method="post">
                                        @method('delete')
                                        @csrf

                                        <input type="submit" class="btn btn-sm btn-danger " value="delete" ><i class="fa-solid fa-trash"></i>

                            

                                    </form>
                                    </td>
      

                                </tr>
                                 @endforeach
                            </tbody>
                            </table>


                  

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
