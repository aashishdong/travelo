<div class="tab-pane" id="tab_home">
    {{-- <div classs="card-info card-outline"> --}}

    <x-adminlte-card theme="info" theme-mode="outline">


        <x-adminlte-text-editor Label="Company You Can Trust" name="branch_1" :config="$config">
            @if (isset($arrangeddata['branch_1'])){{ $arrangeddata['branch_1'] }}
            @endif
        </x-adminlte-text-editor>

        <x-adminlte-text-editor Label="Trusted Reviews" name="trusted_1" :config="$config">
            @if (isset($arrangeddata['trusted_1'])){{ $arrangeddata['trusted_1'] }} @endif
        </x-adminlte-text-editor>


        <x-adminlte-text-editor Label="Secure Payments" name="secure_payments_1" :config="$config">
            @if (isset($arrangeddata['secure_payments_1'])){{ $arrangeddata['secure_payments_1'] }}@endif
        </x-adminlte-text-editor>


        <x-adminlte-text-editor Label="Best Price Guarantee" name="guarantee_1" :config="$config">
            @if (isset($arrangeddata['guarantee_1'])){{ $arrangeddata['guarantee_1'] }}@endif
        </x-adminlte-text-editor>
  

        <x-adminlte-text-editor Label="24/7 Support" name="support_1" :config="$config">
            @if (isset($arrangeddata['support_1'])){{ $arrangeddata['support_1'] }}@endif
        </x-adminlte-text-editor>

      
        <div class="card-info card-outline">
            <div class="form-group">
            <x-adminlte-text-editor Label="Why Travel With Us" name="why_travel_us" :config="$config">
                @if (isset($arrangeddata['why_travel_us'])){{ $arrangeddata['why_travel_us'] }}@endif
            </x-adminlte-text-editor>
            </div>
            
            <x-adminlte-text-editor Label="Professional And Certified" name="certified_des" :config="$config">
                @if (isset($arrangeddata['certified_des'])){{ $arrangeddata['certified_des'] }}@endif
            </x-adminlte-text-editor>
 
            <x-adminlte-text-editor Label="Professional And Certified" name="professional_des" :config="$config">
                @if (isset($arrangeddata['professional_des'])){{ $arrangeddata['professional_des'] }}@endif
            </x-adminlte-text-editor>
        </div>
    </x-adminlte-card>


    {{-- </div> --}}

    {{-- <x-adminlte-text-editor Label="Brnch 1" name="branch_1" :config="$config" >
        @if (isset($arrangeddata['branch_1']))
{{ $arrangeddata['branch_1'] }}
@endif
       </x-adminlte-text-editor>
       <x-adminlte-text-editor Label="Brnch 2" name="branch_2" :config="$config">
        @if (isset($arrangeddata['branch_2']))
{{ $arrangeddata['branch_2'] }}
@endif
       </x-adminlte-text-editor>
       <x-adminlte-text-editor Label="Brnch 3" name="branch_3" :config="$config">
        @if (isset($arrangeddata['branch_3']))
{{ $arrangeddata['branch_3'] }}
@endif
       </x-adminlte-text-editor> --}}
</div>
