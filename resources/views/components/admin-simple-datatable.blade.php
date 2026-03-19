@props(['headers', 'data', 'route'])

<div x-data="dataTable()"
        x-init="initData()"
        @updatesimpledatatable.window="updateData(event)"
        class="p-4 w-full flex flex-col">

    <table class="table datatable">
        <thead>
            <tr>
                @foreach ((array) $headers as $header)
                <th>
                    <div class="flex">
                        <span> {{ $header['name'] }} </span>
                    </div>
                </th>
                @endforeach
            </tr>
        </thead>

        <tbody>
            <template x-for="(item, index) in items" :key="index">
                <tr x-show="checkView(index + 1)">
                    @foreach ((array) $headers as $header)
                        <td class="py-1 px-1 align-middle text-{{ $header['align'] }}">
                            @if($header['html'])
                                <div class="flex justify-{{ $header['align'] }}">
                                    <template  x-for="action in item.{{$header['field']}}">
                                        <div x-html="action"></div>
                                    </template>
                                </div>
                            @else
                                <span x-text="item.{{$header['field']}}"></span>
                            @endif
                        </td>
                    @endforeach
                </tr>
            </template>

            <tr x-show="isEmpty()">
                <td colspan="{{ count($headers) }}" class="text-center py-3 text-gray-900 text-sm">No se encontraron registros.</td>
            </tr>
        </tbody>
    </table>

    <template x-if="showChangePage">
        <div class="flex justify-center mt-5">
            <div role="button" class="border px-2" @click.prevent="changePage(1)">
                <span style="color:#B8B7B0;">First</span>
            </div>
            <div role="button" class="border px-2" @click="changePage(currentPage - 1)">
                <span style="color:#B8B7B0;"><</span>
            </div>
            <template x-for="item in pages">
                <div @click="changePage(item)" role="button" class="border px-2" x-bind:class="{ 'text-bg-secondary': currentPage === item }">
                    <span style="color:#B8B7B0;" x-text="item"></span>
                </div>
            </template>
            <div role="button" class="border px-2" @click="changePage(currentPage + 1)">
                <span style="color:#B8B7B0;">></span>
            </div>
            <div role="button" class="border px-2" @click.prevent="changePage(pagination.lastPage)">
                <span style="color:#B8B7B0;">Last</span>
            </div>
        </div>
    </template>
</div>

<script type="text/javascript">
    let headers = {!! json_encode($headers) !!};
    let data = {!! json_encode($data) !!};
    let route = {!! json_encode($route) !!};

    window.dataTable = function () {
        return {
            showChangePage: true,
            items: [],
            view: 10,
            searchInput: '',
            pages: [],
            offset: 10,
            pagination: {
                total: data.length,
                lastPage: Math.ceil(data.length / 10),
                perPage: 10,
                currentPage: 1,
                from: 1,
                to: 1 * 10
            },
            currentPage: 1,
            sorted: {
                field: headers[0].field,
                rule: 'asc'
            },
            initData() {
                this.items = data
                this.pagination.total = this.items.length
                this.pagination.lastPage = Math.ceil(this.items.length / 10)
                this.showPages()
            },
            checkView(index) {
                return index > this.pagination.to || index < this.pagination.from ? false : true
            },
            changePage(page) {
                if (page >= 1 && page <= this.pagination.lastPage) {
                    this.currentPage = page
                    const total = this.items.length
                    const lastPage = Math.ceil(total / this.view) || 1
                    const from = (page - 1) * this.view + 1
                    let to = page * this.view
                    if (page === lastPage) {
                        to = total
                    }
                    this.pagination.total = total
                    this.pagination.lastPage = lastPage
                    this.pagination.perPage = this.view
                    this.pagination.currentPage = page
                    this.pagination.from = from
                    this.pagination.to = to
                    this.showPages()
                }
            },
            showPages() {
                const pages = []
                let from = this.pagination.currentPage - Math.ceil(this.offset / 2)
                if (from < 1) {
                    from = 1
                }
                let to = from + this.offset - 1
                if (to > this.pagination.lastPage) {
                    to = this.pagination.lastPage
                }
                while (from <= to) {
                    pages.push(from)
                    from++
                }
                this.pages = pages
                this.showChangePage = (from > 2) ? true : false
            },
            isEmpty() {
                return this.pagination.total ? false : true
            },
            updateData(event){
                let config = {};
                if(event.detail != undefined){
                    config = { params: event.detail };
                }
                axios.get(route,config)
                    .then(response => {
                        data = response.data.data
                        this.initData()
                        window.dispatchEvent(new CustomEvent('wait', {detail: { show: false, msg: ''}}))
                    })
                    .catch(error => {
                        console.error(error);
                    });
            }
        }
    }
</script>