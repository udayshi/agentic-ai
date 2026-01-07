from typing import Optional

from db.models import CustomUserArgs, DeleteUserArgs, User
from db.db import SessionLocal



def customUser(args: CustomUserArgs) -> str:
    """Add user and email to the database."""
    session=SessionLocal()
    try:
        user=User(name=args.name,email=args.email)
        session.add(user)              
        session.commit()  
        #print(user.name)   
        return f"User {args.name} with email {args.email}!"
    finally:
        session.close()

def listUser(args: Optional[CustomUserArgs] = None):
    """ 
    List all users from database
    """
    session=SessionLocal()
    try:
       users = session.query(User).all()
       return [
           {"id": user.id, "name": user.name, "email": user.email}
           for user in users
       ]

    finally:
        session.close()


def deleteUser(args: DeleteUserArgs) -> dict:
    """Delete users by name."""
    session=SessionLocal()
    try:
        deleted_count = session.query(User).filter(User.name == args.name).delete()
        session.commit()
        return {"deleted": deleted_count, "name": args.name}
    finally:
        session.close()
