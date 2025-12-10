<x-master-layout>
    <div class="card">
        <div class="card-header">
            <div class="col-md-10">
                <h5>
                   {{$base_class->name}} Subjects
                </h5>
            </div>
            <div class="col-md-2">
                <a href="{{url('base_classes')}}" class="btn btn-outline-black">Back to Classes</a>
            </div>
        </div>
        <div class="card-body" style="padding:15px;">
            <div class="row row-sm">
                @foreach($subjects as $subject)
                    <div class="col-md-4">
                        <div class="box box-block bg-white">
                            <div class="row responsive">
                                <div class="col-md-4 col-sm-4 text-center">
                                    <a href="{{asset('SubjectImages/'.$subject->image)}}">
                                        <img class="img-fluid b-a-radius-circle" 
                                        src="{{asset('SubjectImages/thumbnils/'.$subject->image)}}"
                                        alt="{{$subject->image}}">
                                
                                    </a>
                                </div>
                                <div class="col-md-8 col-sm-8">
                                    <h5>{{$subject->name}}</h5>
                                    <span class="btn btn-purple btn-sm">{{$subject->slug}}</span>
                                    <div>
                                        {{ substr($subject->description, 0, 30)}} {{strlen($subject->description) > 30 ? '...':''}}
                                       
                                    </div>
                                    <p>
                                    <address>
                                       
                                        {{date('M j, Y h:ia', strtotime($subject->created_at))}}<br>
                                        
                                    </address>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                
            </div>
        </div>
    </div>
</x-master-layout>