<table style="border-collapse: collapse; width: 100%;">
    <thead>
        <tr>
            <td colspan="{{ count($headings) }}" style="border: none; padding: 10px 0 14px; font-family: Arial, sans-serif; font-size: 16px; font-weight: bold; color: #111111;">
                {{ $title }}
            </td>
        </tr>
        <tr>
            @foreach($headings as $heading)
                <th style="border: 1px solid #999999; padding: 7px; text-align: left; font-family: Arial, sans-serif; font-size: 11px; font-weight: bold; background-color: #e8edf5;">
                    {{ $heading }}
                </th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @forelse($rows as $row)
            <tr>
                @foreach($row as $value)
                    <td style="border: 1px solid #999999; padding: 7px; text-align: left; font-family: Arial, sans-serif; font-size: 11px;">
                        {{ $value ?? '-' }}
                    </td>
                @endforeach
            </tr>
        @empty
            <tr>
                <td colspan="{{ count($headings) }}" style="border: 1px solid #999999; padding: 7px; font-family: Arial, sans-serif; font-size: 11px;">
                    Belum ada data.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
