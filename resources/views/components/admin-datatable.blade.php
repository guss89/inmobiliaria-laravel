@props(['headers', 'data', 'route'])

<div x-data="dataTable()"
        x-init=" initData()
            $watch('searchInput', value => { search(value) })"
        @updatedatatable.window="updateData(event)"
        class="p-4 w-full flex flex-col">

    <div class="flex justify-between mb-2">
        <div class="flex ms-2">
            <span class="mx-1 place-self-center">Mostrar</span>
            <select x-model="view" @change="changeView()" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
        </div>
        <div>
            <input x-model="searchInput" type="text" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Buscar">
        </div>
    </div>

    <table class="table datatable">
        <thead>
            <tr>
                @foreach ((array) $headers as $header)
                <th>
                    <div class="flex">
                        <span> {{ $header['name'] }} </span>

                        <div class="flex flex-col mx-2">
                            <i class="bi-caret-up-fill" @click="sort('{{$header['field']}}', 'asc')"  x-bind:class="{'text-blue-500': sorted.field === '{{$header['field']}}' && sorted.rule === 'asc'}"></i>

                            <i class="bi-caret-down-fill" @click="sort('{{$header['field']}}', 'desc')" x-bind:class="{'text-blue-500': sorted.field === '{{$header['field']}}' && sorted.rule === 'desc'}"></i>
                        </div>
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
</div>

<script type="text/javascript">
    let headers = {!! json_encode($headers) !!};
    let data  = {!! json_encode($data) !!};
    let route = {!! json_encode($route) !!};

    window.dataTable = function () {
        return {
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
                switch (headers[0].field) {
                    case 'fecha':
                        this.items = data;
                        break;
                    default:
                        this.items = data.sort(this.compareOnKey(headers[0].field, 'asc'));
                        break;
                }
                this.pagination.total = this.items.length
                this.pagination.lastPage = Math.ceil(this.items.length / 10)

                this.showPages()
            },
            compareOnKey(key, rule) {
                return function(a, b) {
                    // if (key === 'name' || key === 'job' || key === 'email' || key === 'country') {
                        let comparison = 0
                        const fieldA = a[key]
                        const fieldB = b[key]
                        if (rule === 'asc') {
                            if (fieldA > fieldB) {
                                comparison = 1;
                            } else if (fieldA < fieldB) {
                                comparison = -1;
                            }
                        } else {
                            if (fieldA < fieldB) {
                                comparison = 1;
                            } else if (fieldA > fieldB) {
                                comparison = -1;
                            }
                        }
                        return comparison
                    // } else {
                    //     if (rule === 'asc') {
                    //         return a.year - b.year
                    //     } else {
                    //         return b.year - a.year
                    //     }
                    // }
                }
            },
            checkView(index) {
                return index > this.pagination.to || index < this.pagination.from ? false : true
            },
            checkPage(item) {
                if (item <= this.currentPage + 10) {
                    return true
                }
                return false
            },
            search(value) {
                if (value.length > 1) {
                    let keys = [];
                    for (const [key, value] of Object.entries(headers)) { keys.push(value.field); }

                    const options = {
                        shouldSort: true,
                        keys: keys,
                        threshold: 0
                    }
                    const fuse = new Fuse(data, options)
                    this.items = fuse.search(value).map(elem => elem.item)
                } else {
                    this.items = data
                }
                this.changePage(1)
                this.showPages()
            },
            sort(field, rule) {
                this.items = this.items.sort(this.compareOnKey(field, rule))
                this.sorted.field = field
                this.sorted.rule = rule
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
            },
            changeView() {
                this.changePage(1)
                this.showPages()
            },
            isEmpty() {
                return this.pagination.total ? false : true
            },
            updateData(event){
                axios.get(route, { params: event.detail })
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