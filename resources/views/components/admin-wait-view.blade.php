<div    x-data="initComponent()"
        @wait.window="showHide(event)">

    <div x-show="showWaitView" class="wait-view">
        <div class="wait-view-spinner"></div>
        <div class="wait-view-text" x-text="message"></div>
    </div>
</div>

<script>
    function initComponent() {
        return {
            showWaitView: false,
            message: 'Please wait...',
            showHide(event) {
                this.showWaitView = event.detail.show
                this.message = event.detail.msg
            }
        }
    }
</script>