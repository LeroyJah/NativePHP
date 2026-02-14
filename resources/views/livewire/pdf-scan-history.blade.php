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
                <img src="{{ storage_path('app/public/covers/'.$book->isbn.'.jpg') }}" alt="Book_Cover" width="100" height="200">
            </td>
        </tr>
        @endforeach
    </table>
    {{-- The best athlete wants his opponent at his best. --}}
</div>
