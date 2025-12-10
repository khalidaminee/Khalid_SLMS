<div>
     
    <form wire:submit.prevent="searchTutorial">
        <input type="search" wire:model="search" wire:keydown="searchTutorial"  class="form-control b-a" placeholder="Search for tutorials" style="border: 1px solid lightblue;">
        <button type="submit"  class="btn bg-white b-a-0">
            <i class="ti-search"></i>
        </button>
        
    </form>
</div>
