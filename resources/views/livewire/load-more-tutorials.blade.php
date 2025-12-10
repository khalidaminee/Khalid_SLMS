<div
    x-data="{
        checkScroll(){
            window.onscroll = function(ev) {
                // document.body.scrollHeight worked for me instead of document.body.offsetHeight
                if((window.innerHeight + window.scrollY) >= document.body.scrollHeight){
                    // loadMore is livewire function
             
                    @this.loadMore()
                 
                    
                }
            };
        }
    }"
    x-init="checkScroll" 
> 

    
    <button type="button" wire:click="loadMore" class="btn btn-primary">Load More</button>
    
</div>
    @if($tutorials->hasMorePages())
        @livewire('load-more-tutorials', ['page' => $page, 'perPage' => $perPage])
    @endif
