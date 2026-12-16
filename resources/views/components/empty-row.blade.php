@props(['columns'])

<tr>
    <td colspan="{{ $columns }}">{{ $slot }}</td>
</tr>
