<div>
    
    <div class="pt-10 py-5 px-10" style="padding-top: 70px;">
       
        @forelse($tutorials as $tutorial)
           
            <div class="card card-outline-default  py-10 px-10  shadow shadow-md">
                <div class="card-block ">
                    <div class="card-header text-2xl text:bold">{{ $tutorial->title}}</div>
                    <h6 class="card-subtitle text-info pt-5">{{ $tutorial->utype}}</h5>
                </div>
                   
                <div class="card-block">
                   <div class="card-body">
                          
                        @if($tutorial->file != "")
                            @if($tutorial->file_extension == 'avi' || $tutorial->file_extension == 'mp4'|| 
                            $tutorial->file_extension == 'm4v' || $tutorial->file_extension =="mpg" || $tutorial->file_extension == "mpeg" 
                            || $tutorial->file_extension == "wmv"  || $tutorial->file_extension == "mov" || $tutorial->file_extension == "rm" || $tutorial->file_extension == "ram"
                            || $tutorial->file_extension == "swf" || $tutorial->file_extension == "flv" || $tutorial->file_extension == "ogg" || $tutorial->file_extension == "webm")
                                
                               
                                <video  controls loop seekable seeking mediaGroup>
                                    <source src="{{ asset('storage/toturialfiles/'.$tutorial->file) }}" type="video/mp4">
                                    <source src="{{ asset('storage/toturialfiles/'.substr($tutorial->file, 0, strlen($tutorial->file) - strlen($tutorial->file_extension) ).'ogg') }}" type="video/ogg">
                                    Your browser does not support the video tag.
                                </video>
                            @elseif($tutorial->file_extension == 'jpg' || $tutorial->file_extension == 'jpeg' || $tutorial->file_extension == 'png' || $tutorial->file_extension == 'gif' || $tutorial->file_extension == 'svg')
                                <a href="{{ asset('storage/toturialfiles/'.$tutorial->file) }}" class="image-popup-no-margins">
                                    <img src="{{ asset('storage/toturialfiles/'.$tutorial->file) }}" width="430px;" alt="{{ $tutorial->file }}">
                            
                                </a>
                            @endif
                        
                        @endif
                   
                    <p class="card-text text-lg"> {!! $tutorial->description !!}</p>
                        <h6 class="card-subtitle text-info text-sm">{{date('M j, Y h:ia', strtotime($tutorial->created_at))}}</h5>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="col-md-10"></div>
                                <div class="col-md-2">
                                    <button wire:click="downloadFile('{{ $tutorial->file }}')" class="card-link btn btn-default btn-block text-info">
                                        <i class="fa fa-download"></i> Download File
                                    </button>
                                </div>
                            </div>
                        </div>
                   </div>
                </div>
            </div>
          
            
        @empty
            <div class="row">
                <div class="col-md-12">
                    <div class="alert alert-warning text-lg text-center sm:visible sm:pt-5"><p>No matched record found for this query.</p></div>
                </div>
            </div>
        @endforelse
        
       

         
          
  
    </div>
 
    <!-- Load More Tutorials -->
 
   @if($tutorials->hasMorePages())
       
   <div x-data="{
        observe(){
            const observer = new IntersectionObserver((tutorials) => {
                tutorials.forEach(tutorial => {
                    if(tutorial.isIntersecting){
                     
                        @this.loadMore()
                        
                    }
                })
            })
            observer.observe(this.$el)
        }   
    }" x-init="observe">
        <!-- Loader for loading another page -->

        <div class="text-center" x-show="observe">
            <h1><span class="fa fa-spin fa-spinner text-info text-2x1"></span></h1>
        </div>


    </div>

    @endif 
   

</div>
