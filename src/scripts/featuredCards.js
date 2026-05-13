const SCROLL_SPEED = 218;

const featuredCards = document.getElementById('featured-cards-body');
const leftArrow = document.getElementById('featured-cards-left-arrow');
const rightArrow = document.getElementById('featured-cards-right-arrow');

if (!featuredCards || !leftArrow || !rightArrow) {
    /* DOM incompleto (página diferente ou erro de markup): evita TypeError */
} else {
    function addFeaturedCard(cardImgSrc, cardTitleName, profileName, profileIconSrc, star) {
        const safeName = (n) =>
            typeof n === 'string' && /^[a-zA-Z0-9._-]+$/.test(n) ? n : null;
        const img = safeName(cardImgSrc);
        const prof = safeName(profileIconSrc);
        if (!img || !prof) return;

        const card = document.createElement('button');
        card.className = 'card flex-shrink-0 bnt bnt-featured-card card-style-aureon';

        const cardThumb = document.createElement('img');
        cardThumb.src = `./assets/images/cards/${img}`;
        cardThumb.className = 'bnt-featured-card-thumb card-img-top mt-2 rounded';

        const cardBody = document.createElement('div');
        cardBody.className =
            'card-body text-white d-flex px-2 py-0 flex-column justify-content-between';

        const cardTitle = document.createElement('p');
        cardTitle.className = 'card-title fs-6 line-clamp-card text-start';
        cardTitle.textContent = cardTitleName;
        cardThumb.alt = String(cardTitleName).slice(0, 200);

        const cardInfo = document.createElement('div');
        cardInfo.className = 'bnt-featured-card-info pb-2 d-flex justify-content-between';

        const cardProfile = document.createElement('a');
        cardProfile.className =
            'd-flex gap-1 align-items-center justify-content-center text-decoration-none';

        const cardProfileIcon = document.createElement('img');
        cardProfileIcon.className = 'my-0 py-0 rounded-pill img-fluid featured-card-prof-icon';
        cardProfileIcon.src = `./assets/images/profile/${prof}`;
        cardProfileIcon.alt = '';

        const cardNickname = document.createElement('p');
        cardNickname.textContent = profileName;
        cardNickname.className = 'text-white py-0 my-0';

        cardProfile.appendChild(cardProfileIcon);
        cardProfile.appendChild(cardNickname);

        const cardStar = document.createElement('p');
        cardStar.className = 'py-0 my-0';
        cardStar.appendChild(document.createTextNode(String(star) + ' '));
        const starIcon = document.createElement('span');
        starIcon.className = 'bi bi-star-fill';
        cardStar.appendChild(starIcon);

        cardInfo.appendChild(cardProfile);
        cardInfo.appendChild(cardStar);

        cardBody.appendChild(cardTitle);
        cardBody.appendChild(cardInfo);

        card.appendChild(cardThumb);
        card.appendChild(cardBody);

        featuredCards.appendChild(card);
    }

    for (let i = 0; i < 10; i++) {
        addFeaturedCard(
            'ceumacard.jpg',
            'Universidade Ceuma (ou Uniceuma) é uma tradicional instituição de ensino superior particular com sede em São Luís, Maranhão, fundada em 1990',
            'ceumaofficial',
            'ceumaofficial.png',
            '5.0'
        );
    }

    leftArrow.addEventListener('click', function () {
        featuredCards.scrollBy({ left: -SCROLL_SPEED, behavior: 'smooth' });
    });

    rightArrow.addEventListener('click', function () {
        featuredCards.scrollBy({ left: SCROLL_SPEED, behavior: 'smooth' });
    });
}
