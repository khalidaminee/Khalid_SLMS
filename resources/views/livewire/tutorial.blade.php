<div>
    @if (session()->has('success'))
		<div class="alert alert-success-fill alert-dismissible fade in"  role="alert" id="alert" 
        style="z-index: 100; position: fixed;"
        >
		    <i class="fa fa-check-square-o"></i><strong>Success: </strong> {{ session('success') }}
		</div>
    @endif
    @if (session()->has('error'))
		<div class="alert alert-danger-fill alert-dismissible fade in"  role="alert" id="alert" 
        style="z-index: 100; position: fixed;"
        >
		    <i class="fa fa-check-square-o"></i><strong>Error: </strong> {{ session('error') }}
		</div>
    @endif
    <!-- <div class="col-md-12 fixed"> -->
        <!-- Create Button  -->
            <button type="button" class="btn btn-success" wire:click="createShowModal">
                <i class="fa fa-plus"></i> Create New Tutorials
            </button>
        
        <!-- Create Tutoraial Model -->
        <div class="modal animated bounceInUp small-modal" id="showCreateModel" tabindex="-1"  role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-success">
                        <button type="button" wire:click="$emit('close')"  class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class="text-danger">×</span>
                        </button>
                        <h4 class="modal-title" id="mySmallModalLabel">Create Tutoraial</h4>
                    </div>
                    @livewire('tutorial-form')
                </div>
            </div>
        </div>
        <!-- Delete Tutorial Modal  -->
    
        <div class="modal animated bounceInUp small-modal" id="deleteTutorial" tabindex="-1"  role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-danger">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class="text-danger">×</span>
                        </button>
                        <h4 class="modal-title" id="mySmallModalLabel">Delete Tutorial </h4>
                    </div>
                    
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                            
                                <h4><i class="fa fa-question-mark"></i> Do you really want to delete this tutorial?</h4>
                            </div>
                        </div>
                        
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i> Cancel</button>
                        <button  type="button" wire:click="deleteTutorial" class="btn btn-danger"><i class="fa fa-delete"></i> Yes, Delete It</button>
                    </div>
            
                </div>
            </div>
        </div>
        <!-- GET ALL Tutorials Part -->
        <div class="card">
            <div class="card-header ">
                <div class="col-md-12 text-bold text-x1">
                    <h5>SLMS Tutorials</h5>
                </div>
            </div>
            <div class="card-body" style="padding: 15px;">
                  <!-- Search Form -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="col-md-12">
                            <div class="col-md-9"></div>
                            <div class="col-md-3">
                                <div class="f-form mb-1">
                                
                                        <div class="form-group l-h-1-5 m-0">
                                            <div class="input-group">
                                            <input type="search" wire:model.debounce.500ms="searchForTutorial" placeholder="Search" 
                                                class="shadow appearance-none border rounded w-full  px-1 text-gray-700
                                                leading-tight focus:outline-none focus:shadow-outline">
                                            </div>
                                        </div>
                                  
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>
                <table class="table table-striped  table-auto w-full ">
                    <thead>
                        <th class=" px-4 py-2">
                            <div class="flex item-center">
                                <button wire:click="sortBy('id')">
                                    ID      
                                    <x-sort-icon sortField="id" :sort-by="$sortBy" :sort-Asc="$sortAsc" />
                                </button>

                            </div>
                        </th>
                        <th class="px-4 py-2">
                            <div class="flex item-center">
                                <button wire:click="sortBy('id')">
                                    Title      
                                    <x-sort-icon sortField="id" :sort-by="$sortBy" :sort-Asc="$sortAsc" />
                                </button>
                                
                            </div>
                        </th>
                        <th class="px-4 py-2">
                            <div class="flex item-center">
                                <button wire:click="sortBy('id')">
                                    For     
                                    <x-sort-icon sortField="id" :sort-by="$sortBy" :sort-Asc="$sortAsc" />
                                </button>
                                
                            </div>
                        </th>
                        <th class="px-4 py-2">
                            <div class="flex item-center">
                                <button wire:click="sortBy('id')">
                                    Description     
                                    <x-sort-icon sortField="id" :sort-by="$sortBy" :sort-Asc="$sortAsc" />
                                </button>
                                
                            </div>
                        </th>
                        <th class="px-4 py-2">
                            <div class="flex item-center">
                                
                                <button wire:click="sortBy('id')">
                                    File <x-sort-icon sortField="id" :sort-by="$sortBy" :sort-Asc="$sortAsc" />
                                </button>
                            </div>
                        </th>
                        <th class="px-4 py-2">
                            <div class="flex item-center">
                                
                                <button wire:click="sortBy('id')">
                                    create At  <x-sort-icon sortField="id" :sort-by="$sortBy" :sort-Asc="$sortAsc" />
                                </button>
                            </div>
                        </th>
                        <th class="px-4 py-2">Operations</th>

                        
                    </thead>
                    <tbody>
                        @foreach($tutorials as $tutorial)
                            <tr>
                                <td class="border px-4 py-2">{{$tutorial->id}}</td>
                                <td class="border px-4 py-2">{{$tutorial->title}}</td>
                                <td class="border px-4 py-2">{{$tutorial->utype}}</td>
                                <td class="border px-4 py-2">{!! $tutorial->description !!}</td>
                                <td class="border px-4 py-2">
                                    @if($tutorial->file != "")
                                        @if($tutorial->file_extension == 'avi' || $tutorial->file_extension == 'mp4'|| 
                                        $tutorial->file_extension == 'm4v' || $tutorial->file_extension =="mpg" || $tutorial->file_extension == "mpeg" 
                                        || $tutorial->file_extension == "wmv"  || $tutorial->file_extension == "mov" || $tutorial->file_extension == "rm" || $tutorial->file_extension == "ram"
                                        || $tutorial->file_extension == "swf" || $tutorial->file_extension == "flv" || $tutorial->file_extension == "ogg" || $tutorial->file_extension == "webm")
                                            <video  width="200" controls loop >
                                                <source src="{{ asset('storage/toturialfiles/'.$tutorial->file) }}" type="video/mp4">
                                                <source src="{{ asset('storage/toturialfiles/'.$tutorial->file) }}" type="video/ogg">
                                                Your browser does not support the video tag.
                                            </video>
                                        @elseif($tutorial->file_extension == 'jpg' || $tutorial->file_extension == 'jpeg' || $tutorial->file_extension == 'png' || $tutorial->file_extension == 'gif')
                                            <img src="{{ asset('storage/toturialfiles/'.$tutorial->file) }}" width="200px;" alt="{{ $tutorial->file }}">
                                        @endif
                                    @else
                                        File Not Exist.
                                    @endif
                                
                                </td>
                                <td class="border px-4 py-2">{{date('M j, Y h:ia', strtotime($tutorial->created_at))}}</td>
                                <td class="border px-4 py-2">
                                        <button  wire:click="selectedItem({{ $tutorial->id }}, 'edit')" class="btn btn-primary" data-toggle="modal" data-target="#modalFormDelete"> 
                                            <i class="fa fa-edit"></i> Edit
                                        </button>
                                        <button  wire:click="selectedItem({{ $tutorial->id }}, 'delete')" class="btn btn-danger" data-toggle="modal" data-target="#modalFormDelete"> 
                                            Delete
                                        </button>
                                    
                                </td>
                                
                            </tr>
                            
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                <div class="col-md-12">
                    <div class="pagination">{{ $tutorials->links() }}</div>
                </div>
            </div>
            </div>
        </div>   

    <!-- </div> -->



</div>
