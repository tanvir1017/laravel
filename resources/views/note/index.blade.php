<x-layout>
    <div class="note-container">
        <a href="{{ route("note.create") }}" class="new-note-btn">New Note</a>
        
        <div class="notes">
            @foreach ($notes as $n)
                <div class="note">
                    <div class="note-body">
                    {{ Str::words($n->note, 30, '***') }}
                    </div>

                    <div class="note-buttons">
                        <a href='{{ route("note.show", $n) }}' 
                        class="note-edit-button">View</a>

                        <a href="{{ route("note.edit", $n) }}" class="note-edit-button">Edit</a>
                        
                        <form action="{{ route("note.destroy", $n) }}" method="POST">  

                            @csrf
                            @method('DELETE')
    
                            <button class="note-delete-button">Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
            
        </div>

        <div class="bg-red-500">
            <div class="pagination">
                {{ $notes->links() }}
            </div>
        </div>
    </div>
</x-layout>
