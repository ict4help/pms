@props(['projects'])

<div class="row">
    <div class="col-sm-12 col-md-6">
        <div class="shadow rounded p-4 mb-4 bg-success" style="border-top: 20px solid darkolivegreen;">
            <form method="GET" action="{{ route($projects['route']) }}">
                <input type="hidden" name="selection" value="Active">
                <input type="submit" class="btn bg-white text-success" value="Active">
                <span class="float-end">{{ $projects['active'] }}/{{ $projects['total'] }}</span>
            </form>
            <hr>
            <div class="progress" style="height: 5px;">
                <div class="progress-bar bg-danger" style="width: {{ $projects['percentages']['active'] }}%"></div>
            </div>
        </div>
    </div>

    <div class="col-sm-12 col-md-6">
        <div class="shadow rounded p-4 mb-4 bg-warning" style="border-top: 20px solid darkolivegreen;">
            <form method="GET" action="{{ route($projects['route']) }}">
                <input type="hidden" name="selection" value="Inactive">
                <input type="submit" class="btn bg-white text-warning" value="Inactive">
                <span class="float-end">{{ $projects['inactive'] }}/{{ $projects['total'] }}</span>
            </form>
            <hr>
            <div class="progress" style="height: 5px;">
                <div class="progress-bar bg-success" style="width: {{ $projects['percentages']['inactive'] }}%"></div>
            </div>
        </div>
    </div>
</div>
