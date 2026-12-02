{{-- Filtre de période (et champs supplémentaires via $slot-like @include data) --}}
<div class="form-group mr-2 mb-2">
    <label class="mr-1 mb-0">Du</label>
    <input type="date" name="debut" class="form-control" value="{{ $debut->format('Y-m-d') }}">
</div>
<div class="form-group mr-2 mb-2">
    <label class="mr-1 mb-0">au</label>
    <input type="date" name="fin" class="form-control" value="{{ $fin->format('Y-m-d') }}">
</div>
