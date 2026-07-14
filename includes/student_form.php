<form method="POST">

    <p>
        <label>Name</label><br>
        <input
            type="text"
            name="name"
            value="<?= htmlspecialchars($name ?? '') ?>"
        >
    </p>

    <p>
        <label>Email</label><br>
        <input
            type="email"
            name="email"
            value="<?= htmlspecialchars($email ?? '') ?>"
        >
    </p>

    <p>
        <label>Age</label><br>
        <input
            type="number"
            name="age"
            value="<?= htmlspecialchars($age ?? '') ?>"
        >
    </p>

    <p>
        <label>Course</label><br>
        <input
            type="text"
            name="course"
            value="<?= htmlspecialchars($course ?? '') ?>"
        >
    </p>

    <button type="submit">Submit</button>

</form>
