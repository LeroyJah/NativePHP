<div>
    <table>
        <tr>
            <th>ISBN</th>
            <th>Title</th>
            <th>Author</th>
            <th>Cover</th>
        </tr>
        @foreach($books as $book)
        <tr>
            <td>{{ $book->isbn}}</td>
            <td>{{ $book->title}}</td>
            <td>{{ $book->author}}</td>
            <td>
                <img src="{{ public_path('storage/covers/26272843482769.jpg') }}" alt="Book_Cover">
            </td>
        </tr>
        @endforeach
    </table>
    {{-- The best athlete wants his opponent at his best. --}}
</div>
