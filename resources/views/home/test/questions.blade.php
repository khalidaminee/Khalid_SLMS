<x-master-layout>
    <div class="card">
        <div class="card-header">Add Question To Test</div>
        <div class="card-body">
            <table class="table responsive">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Test Name</th>
                        <th>Test Description</th>
                        <th>End Date</th>
                        <th>Test Duration </th>
                        <th>Created Date </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $test->id }}</td>
                        <td>{{ $test->name }}</td>
                        <td>{{ $test->description }}</td>
                        <td>{{ $test->end_date }}</td>
                        <td>{{ $test->duration }}</td>
                        <td>{{ $test->created_at }}</td>
                    </tr>
                </tbody>
            </table>
            <div class="card" style="padding: 5px;">
                <div class="card-header">Add Questions Here</div>
                <form action="{{\LaravelLocalization::localizeURL('storeQuestions'.$test->id)}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body" style="padding: 5px;">
                        @livewire('questions', ['test' => $test])
                    </div>
                    <div class="card-footer">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="col-md-8"></div>
                                <div class="col-md-2">
                                    <a href="{{ route('tests') }}" class="btn btn-secondary btn-block">
                                        <i class="fa fa-close"></i> {{\LaravelLocalization::transRoute('message.cancel')}}
                                    </a>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-block btn-success">
                                        <i class="fa fa-save"></i> {{\LaravelLocalization::transRoute('message.save')}}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-master-layout>