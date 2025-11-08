<?php
if (session_status() == PHP_SESSION_NONE) session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
}
?>
<?php include "includes/schedule-header.php";?>

  <div class="hero-schedule-schedule">
        <h2 class="classes"> Our-Classes <button class="c-btn"><a href="membership.php" style="color: #fff;">Become A Member</a></button></h2>
        <p>In addition to the set schedule below, we offer changing classes each week, including classes on Sunday. <a href="#">Please check our Facebook page regularly for the most up-to-date schedule!</a></p>
        <ul class="hours"><b>Open Gym Hours in The Grit Room :</b>
            <li>Monday to Friday: 6:00am - 9:00pm</li>
            <li>Saturday: 8:00am - 6:00pm</li>
            <li>Sunday: 8:00am - 4:00pm</li>
            <br>
            <li>Interested in personal training? Stop in or call to learn more and schedule your sessions: (585) 697-4871.</li> 
        </ul>

</p>
    </div>
    <div class="classes-plans"  data-aos="fade-down" data-aos-duration="1000" data-aos-delay="200">
                        <h2 class="class"  data-aos="fade-down" data-aos-duration="1000" data-aos-delay="200"> weekly schedule & trainer</h2>
<table class="table" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
    <thead>
        <tr class="table-header">
            <th>Day</th>
            <th data-time-start="06:00">6:00-7:00</th>
            <th data-time-start="07:30">7:30-8:30</th>
            <th data-time-start="09:00">9:00-10:00</th>
            <th data-time-start="10:30">10:30-11:30</th>
            <th data-time-start="12:00">12:00-1:30</th>
            <th data-time-start="17:00">5:00-7:30</th>
        </tr>
    </thead>
    <tbody>
        <tr >
            <td data-label="Day">Mondays</td>
            <td data-label="6:00-7:00">Sunrise Strength with Odogwu <br><button type="button" class="book-slot-btn">Book</button></td>
            <td data-label="7:30-8:30">Bootcamp with Rachel <br><button type="button" class="book-slot-btn">Book</button></td>
            <td data-label="9:00-10:00">Pilates Fusion with Micheal <br><button type="button" class="book-slot-btn">Book</button></td>
            <td data-label="10:30-11:30">Bootcamp with Emilly <br><button type="button" class="book-slot-btn">Book</button></td>
            <td data-label="12:00-1:30">Wide Ride with Sarah <br><button type="button" class="book-slot-btn">Book</button></td>
            <td data-label="5:00-7:30">800 REPs with David <br><button type="button" class="book-slot-btn">Book</button></td>
        </tr>
        <tr>
            <td data-label="Day">Tuesdays</td>
            <td data-label="6:00-7:00">Power Flow with Anna <br><button type="button" class="book-slot-btn">Book</button></td>
            <td data-label="7:30-8:30">Total Body Circuit with John <br><button type="button" class="book-slot-btn">Book</button></td>
            <td data-label="9:00-10:00">Pilates with Emily <br><button type="button" class="book-slot-btn">Book</button></td>
            <td data-label="10:30-11:30">Fit Kids with Lisa <br><button type="button" class="book-slot-btn">Book</button></td>
            <td data-label="12:00-1:30">Wide Ride with Sarah <br><button type="button" class="book-slot-btn">Book</button></td>
            <td data-label="5:00-7:30">Arms & Abs with Melissa <br><button type="button" class="book-slot-btn">Book</button></td>
        </tr>
        <tr>
            <td data-label="Day">Wednesdays</td>
            <td data-label="6:00-7:00">Sunrise Strength with Odogwu <br><button type="button" class="book-slot-btn">Book</button></td>
            <td data-label="7:30-8:30">Bootcamp with Rachel <br><button type="button" class="book-slot-btn">Book</button></td>
            <td data-label="9:00-10:00">Pilates Fusion with Micheal <br><button type="button" class="book-slot-btn">Book</button></td>
            <td data-label="10:30-11:30">Bootcamp with Emilly <br><button type="button" class="book-slot-btn">Book</button></td>
            <td data-label="12:00-1:30">Wide Ride with Sarah <br><button type="button" class="book-slot-btn">Book</button></td>
            <td data-label="5:00-7:30">Barre with Sophie <br><button type="button" class="book-slot-btn">Book</button></td>
        </tr>
        <tr>
            <td data-label="Day">Thursdays</td>
            <td data-label="6:00-7:00">Power Flow with Anna <br><button type="button" class="book-slot-btn">Book</button></td>
            <td data-label="7:30-8:30">Total Body Circuit with John <br><button type="button" class="book-slot-btn">Book</button></td>
            <td data-label="9:00-10:00">Pilates with Emily <br><button type="button" class="book-slot-btn">Book</button></td>
            <td data-label="10:30-11:30">Fit Kids with Lisa <br><button type="button" class="book-slot-btn">Book</button></td>
            <td data-label="12:00-1:30">Wide Ride with Sarah <br><button type="button" class="book-slot-btn">Book</button></td>
            <td data-label="5:00-7:30">Pound with David <br><button type="button" class="book-slot-btn">Book</button></td>
        </tr>
        <tr>
            <td data-label="Day">Fridays</td>
            <td data-label="6:00-7:00">Sunrise Strength with Odogwu <br><button type="button" class="book-slot-btn">Book</button></td>
            <td data-label="7:30-8:30">Bootcamp with Rachel <br><button type="button" class="book-slot-btn">Book</button></td>
            <td data-label="9:00-10:00">Pilates Fusion with Micheal <br><button type="button" class="book-slot-btn">Book</button></td>
            <td data-label="10:30-11:30">Bootcamp with Emilly <br><button type="button" class="book-slot-btn">Book</button></td>
            <td data-label="12:00-1:30">Wide Ride with Sarah <br><button type="button" class="book-slot-btn">Book</button></td>
            <td data-label="5:00-7:30">The Grit Room Open Gym</td>
        </tr>
        <tr>
            <td data-label="Day">Saturdays</td>
            <td data-label="6:00-7:00">--</td>
            <td data-label="7:30-8:30">--</td>
            <td data-label="9:00-10:00">Fit Kids with Lisa <br><button type="button" class="book-slot-btn">Book</button></td>
            <td data-label="10:30-11:30">Total Body Circuit with John <br><button type="button" class="book-slot-btn">Book</button></td>
            <td data-label="12:00-1:30">Wide Ride with Sarah <br><button type="button" class="book-slot-btn">Book</button></td>
            <td data-label="5:00-7:30">The Grit Room Open Gym</td>
        </tr>
       
    </tbody>
</table>

    </div>
    <div class="classes-descriptions"  data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                <h2 class="class"> Class Descriptions</h2>
        <div class="description">
                <h2  class="classes-description" data-target="faq1">800 REPs <small>50 mins  <ion-icon name="caret-down-outline"></ion-icon></small></h2>
            <p id="faq1" >Created by Melissa Buchanan this class is an original. 
                Combining strength and cardio moves into 4 blocks where the number of repetitions increases with each block. By the end of the workout, the total number of reps equals, you guessed it - 800.
                 This class will not only give you a great workout, but you WILL feel so accomplished and successful. Shoes required, all other equipment provided.</p>

    </div>
        <div class="description"  data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                <h2 class="classes-description" data-target="faq2">Arms & Abs <small>45 mins  <ion-icon name="caret-down-outline"></ion-icon></small> </h2>
            <p id="faq2" >Tuesdays just got better with a fun 45 minute low impact arm and ab class. We will use light weight dumbbells for upper body followed by core on the floor. (Weights and mats are provided.) A great workout for all fitness levels. Join us!</p>

    </div>
        <div class="description"  data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                <h2 class="classes-description" data-target="faq3">BARRE <small>50 mins  <ion-icon name="caret-down-outline"></ion-icon></small></h2>
            <p id="faq3" >Barre utilizes ballet principals to create a unique fitness experience. In just a few simple moves, your muscles will be shaking. This class always incorporates both upper and lower body exercises, all low impact and effective! Modifications are available to suit the needs of any fitness level.</p>

    </div>
        <div class="description"  data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                <h2 class="classes-description" data-target="faq4">BOOTCAMP <small>50 min  <ion-icon name="caret-down-outline"></ion-icon></small></h2>
            <p id="faq4" >Usually done with stations around the room, this is a higher intensity and higher impact class. We focus on strength, team work and empowerment. You will usually finish with a WOD (workout of the day) and get your name on our white board for the month. This class leaves you with a great feeling of accomplishment (and sweat). 😉</p>
    </div>
        <div class="description"  data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                <h2 class="classes-description"  data-target="faq5">FIT KIDS<small>45 min  <ion-icon name="caret-down-outline"></ion-icon></small></h2>
            <p id="faq5">Fit Kids is a fun, 45-minute class where kids rotate through four stations around the room: Agility, balance, upper body and Lower body. If there is time, we finish with a game at the end. They will have fun, be challenged and work on actual skills. $5 a child. For ages 5 to 13.</p>

    </div>
        <div class="description"  data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                <h2 class="classes-description" data-target="faq6">PILATES <small>30 min  <ion-icon name="caret-down-outline"></ion-icon></small></h2>
            <p id="faq6">This is a mat class that focuses on strengthening the core through slow controlled movements and breathing. You may not break a sweat, but you will be pleasantly surprised at how effective this workout is. No shoes needed, mats provided. Currently 30 minutes in length and available in person or on zoom. $5 a class.</p>

    </div>
        <div class="description"  data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                <h2 class="classes-description" data-target="faq7">PILATES  fusion<small>50 min  <ion-icon name="caret-down-outline"></ion-icon></small></h2>
            <p id="faq7">🌀Pilates fusion is an upbeat 50 minute low impact mat class. Inspired by PiYo, Barre, and Piloxing Melissa has designed a class to blend them all for a great total body low impact workout.🌀(Perfect for any fitness level. You will be barefoot on a mat and using light weights).</p>

    </div>
        <div class="description"  data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                <h2 class="classes-description" data-target="faq8">pound <small>50 min  <ion-icon name="caret-down-outline"></ion-icon></small></h2>
            <p id="faq8">It's the world’s first cardio jam session inspired by playing the drums. The music is loud, the energy is high and the work out is intense. Rip Stix and mats are provided. Shoes are optional. Ages 14 and up. All fitness levels welcome. Class limit of 30.</p>

    </div>
        <div class="description"  data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                <h2 class="classes-description" data-target="faq9">power flow <small>50 min  <ion-icon name="caret-down-outline"></ion-icon></small></h2>
            <p id="faq9">Power Flow takes yoga-inspired movements and combines them with weights and resistance bands to create an amazing, low-impact strength training workout for all levels and abilities. We use the rhythm, speed and phrasing of fun music to keep class participants on the same pace, and to create an inspiring and energetic experience for our students.</p>

    </div>
        <div class="description"  data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                <h2 class="classes-description" data-target="faq10">sunrise strenght<small>50 min  <ion-icon name="caret-down-outline"></ion-icon></small></h2>
            <p id="faq10">Sunrise strength is our morning workout class. We warm up, we do cardio and then we hit strength with dumbbells. Abs are usually our big finish. So in other words, nothing is left out here. Feel free to join this fun, happy group and start your day off right. Let’s go early birds!</p>

    </div>
        <div class="description"  data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                <h2 class="classes-description" data-target="faq11">the grit room open gym <small>45 min  <ion-icon name="caret-down-outline"></ion-icon></small></h2>
            <p  id="faq11">The Grit Room is a gym where you can get your hardcore workout on! There are no machines -- you are the machine. Ball  slam, battle rope, punching bag and box jump your way to a  stronger you. The Grit Room is just how it sounds: A gritty place  for you to get fit and SWEAT. Each week we write out a plan you can follow for tackling each station OR you can make up your own. Once you have been through our orientation, you’re good to go!  You can come use the grit room at your convenience. Open Monday through Friday 5:30am to 7pm and Saturdays 8am to 3pm.</p>

    </div>
        <div class="description"  data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                <h2 class="classes-description" data-target="faq12">total body circuit <small>45 min  <ion-icon name="caret-down-outline"></ion-icon></small></h2>
            <p id="faq12">This 45 minute class is a full body workout addressing all major muscle groups plus some cardio. It will be run on a timed circuit where you will move from station to station or we do it together! All fitness levels welcome from beginners to advanced. This class is a perfect mix of cardio and strength to increase metabolism and torch calories!</p>

    </div>
        <div class="description"  data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                <h2 class="classes-description" data-target="faq13">wide Ride<small>45 min <ion-icon name="caret-down-outline"></ion-icon></small></h2>
            <p id="faq13">Throw away any negative ideas you've had about spin class. Wild Ride will get you pumped and keep you engaged all the way though this 45 minute cardio burn. This class is loosely choreographed and very much driven by the beat of the music. The music is LOUD and motivating! We will travel through sprints, hills, intervals and jumps, and incorporate upper body and core moves. Wild Ride will leave you feeling accomplished, sweaty and motivated! This class has limited availability, please contact us in advance to reserve a bike. All fitness levels welcome!</p>

    </div>
</div>
    <div class="class-btn"  data-aos="fade-down" data-aos-duration="1000" data-aos-delay="200">
        <button><a href="team.php">See Trainers</a></button>
    </div>

        <!-- Inline booking form (fills from JS when user clicks Book) -->
        <section class="profile-card" style="max-width:600px;margin:24px auto;">
            <h3>Book a class</h3>
            <?php if (!empty($_SESSION['booking_success'])): ?>
                <div style="color:var(--success);font-weight:600;margin-bottom:8px"><?php echo htmlspecialchars($_SESSION['booking_success']); unset($_SESSION['booking_success']); ?></div>
            <?php endif; ?>
            <?php if (!empty($_SESSION['booking_error'])): ?>
                <div style="color:var(--error);font-weight:600;margin-bottom:8px"><?php echo htmlspecialchars($_SESSION['booking_error']); unset($_SESSION['booking_error']); ?></div>
            <?php endif; ?>
            <form id="classBookingForm" action="book_class.php" method="post">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
                <input type="hidden" name="class_name" id="class_name">
                <input type="hidden" name="trainer" id="trainer">
                <div style="margin-bottom:8px">
                    <label class="small">Date<br>
                        <input type="date" name="date" id="class_date" required>
                    </label>
                </div>
                <div style="margin-bottom:8px">
                    <label class="small">Time<br>
                        <input type="time" name="time" id="class_time" required>
                    </label>
                </div>
                <div>
                    <button class="btn" type="submit">Confirm booking</button>
                </div>
            </form>
        </section>

<?php include "includes/footer-2.php";?>
<script>
// JS to populate booking form when clicking "Book" on a schedule slot
document.addEventListener('DOMContentLoaded', function(){
    function getNextDateForWeekday(dayName) {
        const days = {Sunday:0, Monday:1, Tuesday:2, Wednesday:3, Thursday:4, Friday:5, Saturday:6};
        const target = days[dayName];
        if (target === undefined) return null;
        const today = new Date();
        const todayDow = today.getDay();
        let diff = (target - todayDow + 7) % 7;
        if (diff === 0) diff = 7; // next occurrence (not today)
        const next = new Date(today.getFullYear(), today.getMonth(), today.getDate() + diff);
        return next.toISOString().slice(0,10);
    }

    document.querySelectorAll('.book-slot-btn').forEach(function(btn){
        btn.addEventListener('click', function(e){
            const cell = e.target.closest('td');
            const row = e.target.closest('tr');
            const dayCell = row.querySelector('td');
            const dayName = dayCell ? dayCell.textContent.trim() : '';
            // parse class and trainer from cell text (format: "Class Name with Trainer")
            let text = cell.childNodes[0] ? cell.childNodes[0].textContent.trim() : cell.textContent.trim();
            // remove the Book button text
            text = text.replace(/Book$/, '').trim();
            // split on " with " to separate trainer if present
            let className = text;
            let trainer = '';
            const parts = text.split(/\swith\s/i);
            if (parts.length > 1) { className = parts[0].trim(); trainer = parts[1].trim(); }

            // get column index for time from header
            const cellIndex = cell.cellIndex;
            const thead = document.querySelector('.table thead');
            let timeVal = '';
            if (thead) {
                const th = thead.querySelectorAll('th')[cellIndex];
                if (th && th.dataset && th.dataset.timeStart) timeVal = th.dataset.timeStart;
            }

            // fill form
            const form = document.getElementById('classBookingForm');
            if (!form) return;
            document.getElementById('class_name').value = className;
            document.getElementById('trainer').value = trainer;
            // set date to next occurrence of day
            const nextDate = getNextDateForWeekday(dayName) || new Date().toISOString().slice(0,10);
            document.getElementById('class_date').value = nextDate;
            if (timeVal) {
                document.getElementById('class_time').value = timeVal;
            }
            form.scrollIntoView({behavior:'smooth'});
        });
    });
});
</script>