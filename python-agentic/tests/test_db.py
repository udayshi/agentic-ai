import os
import sys
import unittest
from sqlalchemy import create_engine
from sqlalchemy.orm import sessionmaker

# ensure parent folder (with db.py, models.py) is on path
CURRENT_DIR = os.path.dirname(os.path.abspath(__file__))
PARENT_DIR = os.path.dirname(CURRENT_DIR)
sys.path.append(PARENT_DIR)

from db.db import Base
from db.models import User


class UserModelTestCase(unittest.TestCase):
    @classmethod
    def setUpClass(cls):
        # In-memory SQLite database
        engine = create_engine("sqlite:///:memory:", echo=False)
        cls.Session = sessionmaker(bind=engine, autoflush=False, autocommit=False)

        # Create tables once for all tests in this class
        Base.metadata.create_all(bind=engine)

    def setUp(self):
        # Fresh session per test
        self.session = self.Session()

    def tearDown(self):
        self.session.close()

    def test_insert_single_user(self):
        user = User(name="Test User", email="test@example.com")
        self.session.add(user)
        self.session.commit()
        self.session.refresh(user)

        self.assertIsNotNone(user.id)
        self.assertEqual(user.name, "Test User")

    def test_insert_multiple_users(self):
        users = [
            User(name="Uday", email="uday@uday.com.np"),
            User(name="Shiwakoti", email="shiwakoti@uday.com.np"),
        ]
        self.session.add_all(users)
        self.session.commit()

        count = self.session.query(User).count()
        self.assertEqual(count, 2)


if __name__ == "__main__":
    unittest.main()
