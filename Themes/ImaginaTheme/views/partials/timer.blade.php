<div id="timer">
  <div class="content d-flex justify-content-center align-items-center mt-3 mt-sm-0 ml-sm-3 pl-sm-1">
    <div>
      <div id="timeDay" class="time text-secondary text-capitalize font-weight-bold">
        00
      </div>
      <div class="text-secondary text-capitalize font-600 mt-2 text-center">Dias</div>
    </div>
    <div>
      <div id="timeHour" class="time text-secondary text-capitalize font-weight-bold">
        00
      </div>
      <div class="text-secondary text-capitalize font-600 mt-2 text-center">Hrs</div>
    </div>
    <div>
      <div id="timeMin" class="time text-secondary text-capitalize font-weight-bold">
        00
      </div>
      <div class="text-secondary text-capitalize font-600 mt-2 text-center">Min</div>
    </div>
    <div>
      <div id="timeSec" class="time text-secondary text-capitalize font-weight-bold">
        00
      </div>
      <div class="text-secondary text-capitalize font-600 mt-2 text-center">Seg</div>
    </div>
  </div>

</div>
<style>
  #timer .content{
    gap: 24px;
  }

  #timer .time{
    display: flex;
    justify-content: center;
    align-items: center;
    background: #fff;
    min-width: 50px;
    height: 50px;
    border: 1.5px solid var(--primary);
    font-size: 30px;
    border-radius: 10px;
    padding-inline: 5px;
    padding-bottom: 3px;
  }
</style>

<script type="application/javascript">
  const day = 1000 * 60 * 60 * 24;
  const hour = 1000 * 60 * 60;
  const min = 1000 * 60;
  const sec = 1000;

  const getTime = ( countdown ) => {
    const today = new Date().getTime();
    const countDownDate = new Date( countdown ).getTime();
    const time = countDownDate - today;
    if ( time <= 0 ) {
      return {
        days: 0,
        hrs: 0,
        min: 0,
        sec: 0,
        finished: true
      };
    }

    return {
      days: Math.floor( time / day ),
      hrs: Math.floor( ( time % day ) / hour ),
      min: Math.floor( ( time % hour ) / min ),
      sec: Math.floor( ( time % min ) / sec ),
      finished: false
    };
  }

  window.addEventListener( 'DOMContentLoaded', () => {
    const day = document.querySelector( '#timer #timeDay' );
    const hour = document.querySelector( '#timer #timeHour' );
    const min = document.querySelector( '#timer #timeMin' );
    const sec = document.querySelector( '#timer #timeSec' );
    const title = document.querySelector( '#blockTimer .custom-title .title' );
    const countdown = '{{setting('custom::timer.name')}}';

    if ( !day || !hour || !min || !sec ) return;

    const interval = setInterval( () => {
      const timer = getTime( countdown.length <= 0 ? new Date().getTime() : countdown );

      day.innerText = timer.days.toString().padStart( 2, '0' );
      hour.innerText = timer.hrs.toString().padStart( 2, '0' );
      min.innerText = timer.min.toString().padStart( 2, '0' );
      sec.innerText = timer.sec.toString().padStart( 2, '0' );

      if ( timer.finished ) {
        if ( title ) title.innerText = '{{trans('icustom::timer.text.title')}}';
        clearInterval( interval );
      }
    }, 1000 );

  } )
</script>