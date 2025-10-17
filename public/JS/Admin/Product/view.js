function baseUrl() {
    return location.protocol + "//" + location.host + "/";
}

$(document).ready(function () {
    new DataTable('#productTable', {
        ajax: baseUrl() + 'product/list',
        processing: true,
        serverSide: true,
        columns: [
            { data: 'id', name: 'id', title: 'ID' },
            { data: 'name', name: 'name', title: 'Product Name' },
            { data: 'price', name: 'price', title: 'Price' },
            { data: 'stock', name: 'stock', title: 'Stock' },
            { data: 'category', name: 'category', title: 'Category' },
            { 
                data: 'image',
                name: 'image',
                title: 'Image',
                render: function (data) {
                    return data
                        ? `<img src="${baseUrl()}storage/${data}" width="60" class="rounded">`
                        : 'No image';
                }
            },
            { data: 'status', name: 'status', title: 'Status' },
            {
                data: null,
                title: 'Actions',
                orderable: false,
                searchable: false,
                render: function (row) {
                    return `
                        <div class="button-group">
                            <button class="btn-edit flex flex-row justify-center items-center " data-id="${row.id}">
                                <svg xmlns="http://www.w3.org/2000/svg" 
                                    width="24" 
                                    height="24" 
                                    viewBox="0 0 24 24">
                                    <g fill="currentColor" fill-rule="evenodd" clip-rule="evenodd">
                                    <path d="M11.32 6.176H5c-1.105 0-2 .949-2 2.118v10.588C3 20.052 3.895 21 5 21h11c1.105 0 2-.948 2-2.118v-7.75l-3.914 4.144A2.46 2.46 0 0 1 12.81 16l-2.681.568c-1.75.37-3.292-1.263-2.942-3.115l.536-2.839c.097-.512.335-.983.684-1.352z"/><path d="M19.846 4.318a2.2 2.2 0 0 0-.437-.692a2 2 0 0 0-.654-.463a1.92 1.92 0 0 0-1.544 0a2 2 0 0 0-.654.463l-.546.578l2.852 3.02l.546-.579a2.1 2.1 0 0 0 .437-.692a2.24 2.24 0 0 0 0-1.635M17.45 8.721L14.597 5.7L9.82 10.76a.54.54 0 0 0-.137.27l-.536 2.84c-.07.37.239.696.588.622l2.682-.567a.5.5 0 0 0 .255-.145l4.778-5.06Z"/></g>
                                </svg>
                                Edit
                            </button>
                            <button class="btn-delete flex flex-row justify-center items-center" data-id="${row.id}">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    width="24" 
                                    height="24" 
                                    viewBox="0 0 24 24">
                                    <path fill="currentColor" d="M7 21q-.825 0-1.412-.587T5 19V6q-.425 0-.712-.288T4 5t.288-.712T5 4h4q0-.425.288-.712T10 3h4q.425 0 .713.288T15 4h4q.425 0 .713.288T20 5t-.288.713T19 6v13q0 .825-.587 1.413T17 21zm3-4q.425 0 .713-.288T11 16V9q0-.425-.288-.712T10 8t-.712.288T9 9v7q0 .425.288.713T10 17m4 0q.425 0 .713-.288T15 16V9q0-.425-.288-.712T14 8t-.712.288T13 9v7q0 .425.288.713T14 17"/>
                                </svg>
                                Delete
                            </button>
                        </div>
                    `;
                }
            }
        ]
    });
});