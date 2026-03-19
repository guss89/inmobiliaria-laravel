<div    x-data = "alertComponent()"
        x-init = "$watch('openAlertBox', value => {
                    if(value){
                        setTimeout(function () { openAlertBox = false }, 2000)
                    }
                })"
        @popup.window="showPopup(event)"
        class="position-relative" >

    <div class="popup-alert" x-show="openAlertBox"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0">

        <div class="p-3">
            <div class="popup-card text-white text-sm px-4 py-3 rounded-1 shadow-sm d-flex" :class="backgroundColor" role="alert">
                <span x-html="icon"></span>
                <span x-html="popupMessage" class="max-w-60"></span>
                <button type="button" class="btn text-white ml-2" @click="openAlertBox = false">
                    <svg fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" viewBox="0 0 24 24" stroke="currentColor" class="w-4 h-4"><path d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    window.alertComponent = function () {
        return {
            openAlertBox: false,
            backgroundColor: '',
            popupMessage: '',
            icon: '',
            successIcon: `<i class="bi-check-circle bi-md mr-2 text-white"></i>`,
            infoIcon: `<i class="bi-info-circle bi-md mr-2 text-white"></i>`,
            warningIcon: `<i class="bi-exclamation-circle bi-md mr-2 text-white"></i>`,
            dangerIcon: `<i class="bi-x-circle bi-md mr-2 text-white"></i>`,
            showPopup(event) {
                this.openAlertBox = true
                this.popupMessage = `${event.detail.msg}`

                switch (event.detail.type) {
                    case 'success':
                        this.backgroundColor = 'success-bg'
                        this.icon = `${this.successIcon}`
                        break
                    case 'info':
                        this.backgroundColor = 'info-bg'
                        this.icon = `${this.infoIcon}`
                        break
                    case 'warning':
                        this.backgroundColor = 'warning-bg'
                        this.icon = `${this.warningIcon}`
                        break
                    case 'danger':
                        this.backgroundColor = 'danger-bg'
                        this.icon = `${this.dangerIcon}`
                        break
                }
            },
        }
    }
</script>