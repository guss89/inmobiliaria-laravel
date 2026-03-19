@props(['away', 'size'])

<div    x-data="modalComponent()"
        @smodal.window="showModal(event)">
    <div @keydown.window.escape="open = false" x-show="open" class="position-relative" aria-labelledby="modal-title" x-ref="dialog" aria-modal="true">

        <div x-show="open"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="position-fixed z-10 inset-0 transition-opacity default-bg-5"></div>


        <div class="position-fixed z-50 inset-0 overflow-y-auto">
            <div class="d-flex align-items-center justify-content-center min-h-full p-3 text-center">

                <div x-show="open"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 translate-y-4"
                    class="position-relative bg-white rounded-1 text-start overflow-hidden shadow transform transition-all {{ $size }}"
                    @click.away="checkAway()">
                    {{ $slot }}
                </div>

            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    let away = {!! json_encode($away) !!};

    window.modalComponent = function () {
        return {
            open: false,
            away: away,
            element: {},
            showModal(event){
                this.open = event.detail.show
                this.element = event.detail
            },
            checkAway(){
                this.open = (this.away) ? false : true;
            }
        }
    }
</script>