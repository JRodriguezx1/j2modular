<dialog id="miDialogoEliminarItem" class="j2-dialog j2-dialog--md j2-dialog--critical" aria-labelledby="j2VoidTitle" aria-describedby="j2VoidDescription">
    <form id="formAnularConsumo" class="j2-dialog__layout">

        <!-- Header -->
        <header class="j2-dialog__header">
            <span class="j2-icon-box j2-icon-box--xl j2-icon-box--inverse" aria-hidden="true">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </span>

            <div class="j2-dialog__heading">
                <div class="j2-dialog__eyebrow">
                    <span class="j2-badge j2-badge--sm uppercase" data-tone="danger">Acción irreversible</span>
                </div>
                <h2 id="j2VoidTitle" class="j2-dialog__title">Anular consumo</h2>
                <p id="j2VoidDescription" class="j2-dialog__description">Esta acción no se puede deshacer. Confirma cada dato.</p>
            </div>
        </header>

        <!-- Body -->
        <div class="j2-dialog__body">
            <div class="flex flex-col gap-4">
                <!-- Step List -->
                <ol class="j2-step-list j2-step-list--spaceH-3" role="list">
                    <!-- Step 1: Inventory -->
                    <li class="j2-step-list__item"
                        data-tone="primary">
                        <span class="j2-step-list__marker" aria-hidden="true"></span>

                        <div class="j2-step-list__content">

                            <section class="j2-field-panel j2-field-panel--compressed" data-tone="primary" aria-labelledby="j2InventoryTitle">
                                <header class="j2-field-panel__header">
                                    <span class="j2-icon-box j2-icon-box--sm" data-tone="primary" aria-hidden="true">
                                        <i class="fa-solid fa-boxes-stacked"></i>
                                    </span>

                                    <div class="j2-field-panel__heading">
                                        <h3 id="j2InventoryTitle" class="j2-field-panel__title">  Inventario</h3>
                                        <p class="j2-field-panel__description">Define si los productos regresan al stock.</p>
                                    </div>
                                </header>

                                <div class="j2-field-panel__body">
                                    <div class="j2-field">
                                        <span id="j2ReturnStockLabel" class="j2-field__label text-center">
                                            ¿Desea devolver los productos al inventario?
                                        </span>

                                        <div class="j2-segmented j2-segmented--sm" role="radiogroup" aria-labelledby="j2ReturnStockLabel">
                                            <label class="j2-segmented__option">
                                                <input type="radio" name="devolverInventario" value="1" class="j2-segmented__input">
                                                <span class="j2-segmented__text">Sí</span>
                                            </label>
                                            <label class="j2-segmented__option">
                                                <input type="radio" name="devolverInventario" value="0" class="j2-segmented__input" checked>
                                                <span class="j2-segmented__text">No</span>
                                            </label>
                                        </div>

                                    </div>
                                </div>
                            </section>

                        </div>
                    </li>

                    <!-- Step 2: Reason -->
                    <li class="j2-step-list__item" data-tone="neutral">
                        <span class="j2-step-list__marker" aria-hidden="true"></span>
                        <div class="j2-step-list__content">
                            <div class="j2-field-panel j2-field-panel--compressed">

                                <header class="j2-field-panel__header">
                                    <span class="j2-icon-box j2-icon-box--sm" data-tone="neutral" aria-hidden="true">
                                        <i class="fa-solid fa-comment-dots"></i>
                                    </span>
                                    <label for="observacionEliminacion" class="j2-field-panel__title"> Motivo de la anulación </label>
                                </header>

                                <div class="j2-field-panel__body">
                                    <textarea id="observacionEliminacion" name="observacionEliminacion" class="j2-textarea j2-textarea--sm" data-font-size="label" rows="3" placeholder="Indique el motivo por el cual se anula el consumo." required></textarea>
                                </div>

                            </div>
                        </div>
                    </li>

                    <!-- Step 3: Authorization -->
                    <li class="j2-step-list__item" data-tone="danger">
                        <span class="j2-step-list__marker" aria-hidden="true"></span>
                        <div class="j2-step-list__content">
                            <div class="j2-field-panel j2-field-panel--compressed" data-tone="danger">

                                <header class="j2-field-panel__header">
                                    <span class="j2-icon-box j2-icon-box--sm" data-tone="danger" aria-hidden="true">
                                        <i class="fa-solid fa-lock"></i>
                                    </span>
                                    <label for="inputEliminarClave" class="j2-field-panel__title">
                                        Confirmación de seguridad
                                    </label>
                                </header>

                                <div class="j2-field-panel__body">
                                    <div class="j2-field">
                                        <p id="j2VoidAuthorizationHelp" class="j2-field__hint">Ingrese la clave para autorizar la anulación del consumo.</p>

                                        <div class="flex flex-col">
                                            <div class="j2-field__control">
                                                <i class="fa-solid fa-key j2-field__icon" aria-hidden="true"></i>
                                                <input
                                                    id="inputEliminarClave"
                                                    name="clave"
                                                    type="password"
                                                    class="j2-input j2-input--rose j2-input--sm"
                                                    data-font-size="caption"
                                                    placeholder="Ingrese la clave"
                                                    aria-describedby="j2VoidAuthorizationHelp mensajeAnulacion"
                                                    required
                                                >
                                            </div>

                                            <div id="mensajeAnulacion" class="j2-field__error [&:not(:empty)]:mt-j2-2" aria-live="polite"></div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </li>
                </ol>

                <!-- Product summary -->
                <div id="productsInv" class="flex flex-col gap-3">
                    <div class="j2-context-card j2-context-card--compressed">
                        <span class="j2-icon-box j2-icon-box--sm" data-tone="neutral" aria-hidden="true">
                            <i class="fa-solid fa-box"></i>
                        </span>

                        <div class="j2-context-card__content !gap-0">
                            <p class="j2-context-card__meta"> Consumo seleccionado </p>
                            <div class="w-full">
                                <p id="productoNombreId" class="j2-context-card__subject">Bi-Pro Vainilla 5kg</p>
                                <!-- Quantity -->
                                <div class="flex items-center justify-center gap-3">
                                    <label for="cantidadAnulacion" class="j2-field__label">Cantidad a anular:</label>
                                    <div class="w-j2-12 min-w-[8rem]">
                                        <input
                                            id="productoQtyId"
                                            type="number"
                                            inputmode="decimal"
                                            class="j2-input j2-input--sm text-center"
                                            min="0.01"
                                            step="0.01" 
                                            required
                                        >
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="j2-dialog__footer grid grid-cols-2 gap-j2-3">
            <button type="button" class="noeliminar j2-btn j2-btn--secondary j2-btn--sm j2-btn--rounded-xl" data-void-close>
                Cancelar
            </button>
            <button id="btnConfirmarAnulacion" type="submit" class="sieliminar j2-btn j2-btn--danger j2-btn--sm j2-btn--rounded-xl">
                <i class="fa-solid fa-trash-can j2-btn__icon" aria-hidden="true"></i>
                Confirmar
            </button>
        </footer>
    </form>
</dialog>