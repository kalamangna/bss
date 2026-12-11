{{-- Dialog konfirmasi tunggal; dibuka oleh resources/js/app.js untuk form dengan atribut data-confirm. --}}
<dialog id="confirm-dialog" aria-labelledby="confirm-dialog-message" class="m-auto w-full max-w-sm rounded-xl p-0 shadow-xl backdrop:bg-slate-900/50">
    <form method="dialog" class="flex flex-col gap-5 p-6">
        <p id="confirm-dialog-message" class="text-sm font-semibold text-slate-800"></p>
        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            <button value="cancel" class="h-11 rounded-lg border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-500">Batalkan Tindakan</button>
            <button value="confirm" id="confirm-dialog-action" class="h-11 rounded-lg bg-red-600 px-4 text-sm font-semibold text-white hover:bg-red-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600 focus-visible:ring-offset-2"></button>
        </div>
    </form>
</dialog>
